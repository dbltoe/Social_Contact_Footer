<?php
/**
 * Social Contact Footer -- address gate for invited customers.
 *
 * An invitation creates the account with a placeholder address-book row,
 * because customers_default_address_id has to point at a real row on every
 * supported release. Since v1.0.8 the placeholder has a blank street and the
 * store's own country; through v1.0.7 it had country 0, which made core log
 * "Undefined array key" warnings at every sign-in (core reads the primary
 * address through a join on the countries table and found no row). Both
 * shapes are recognized here: an address is usable when its country exists
 * AND it has a street.
 *
 * This observer gives the new customer a clear first step:
 *
 *   NOTIFY_LOGIN_SUCCESS     A customer with no usable address is sent to add
 *                            one, with a message that says so.
 *   every later page         (the plugin's init script calls holdForAddress(),
 *                            below) Until they have added one they are brought
 *                            back to that page, so a checkout can never start
 *                            from a blank address. Costs nothing for anybody
 *                            else: it looks only at a session flag set at
 *                            sign-in.
 *   NOTIFY_MODULE_ADDRESS_BOOK_ADDED_ADDRESS_BOOK_RECORD
 *                            Their first real address replaces the
 *                            placeholder and becomes the primary address, and
 *                            they go back to the page they were heading for
 *                            when they signed in, if there was one.
 *
 * A customer who already has a real address while the primary still points
 * at the placeholder is repaired at sign-in, with no redirect.
 *
 * An invited customer who signs in BEFORE opening the invite link is still
 * pending and cannot buy, so they are not asked for an address yet. The
 * pending-account notice (scf_pending_notice(), in the plugin's function
 * file) sets the session flag for them, the hold below waits while the
 * account is pending, and the address is asked for on the first page after
 * the account turns active. Opening the invite link while signed in asks at
 * once (askForAddress(), below).
 *
 * Admin Add Customer ships a gate of the same kind (same session key). A store
 * running both behaves the same; whichever observer runs first does the work
 * and the other finds nothing left to do.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

if (!class_exists('zcObserverScfAddressGate', false)) {
class zcObserverScfAddressGate extends base
{
    /** Where to send the customer once they have added an address; shared with Admin Add Customer. */
    public const RETURN_KEY = 'dbltoe_address_gate_return';

    /**
     * Set at sign-in while the customer has no usable address, and for a
     * pending invited customer by the pending-account notice; cleared when
     * they add one.
     */
    public const NEEDED_KEY = 'scf_address_gate_needed';

    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_LOGIN_SUCCESS',
            'NOTIFY_MODULE_ADDRESS_BOOK_ADDED_ADDRESS_BOOK_RECORD',
        ]);
    }

    public function updateNotifyLoginSuccess($class, $eventID, $param1 = null)
    {
        // An account still awaiting approval goes where core sends it.
        if (!empty($_SESSION['customers_authorization'])) {
            return;
        }

        $return = null;
        if (isset($_SESSION['navigation']) && !empty($_SESSION['navigation']->snapshot['page'])) {
            $return = (string)$_SESSION['navigation']->snapshot['page'];
        }
        $this->gate($return);
    }

    public function updateNotifyModuleAddressBookAddedAddressBookRecord($class, $eventID, $param1 = null)
    {
        $customer_id = $this->customerId();
        $address_id = (int)($param1['address_id'] ?? 0);
        if ($customer_id === 0 || $address_id === 0) {
            return;
        }

        $state = $this->addressState($customer_id);
        if ($state['default_usable'] || !in_array($address_id, $state['usable'], true)) {
            return;
        }
        $this->makePrimary($customer_id, $address_id);
        unset($_SESSION[self::NEEDED_KEY]);

        if (!empty($_SESSION[self::RETURN_KEY])) {
            $page = (string)$_SESSION[self::RETURN_KEY];
            unset($_SESSION[self::RETURN_KEY]);
            zen_redirect(zen_href_link($page, '', 'SSL'));
        }
    }

    /**
     * Repair a primary that points at an unusable row, or send a customer with
     * no usable address at all to add one.
     *
     * @param string|null $return page to go on to after the address is added
     */
    protected function gate($return)
    {
        $customer_id = $this->customerId();
        if ($customer_id === 0) {
            return;
        }

        $state = $this->addressState($customer_id);
        if ($state['default_usable']) {
            unset($_SESSION[self::NEEDED_KEY]);
            return;
        }
        if (!empty($state['usable'])) {
            $this->makePrimary($customer_id, $state['usable'][0]);
            unset($_SESSION[self::NEEDED_KEY]);
            return;
        }

        $_SESSION[self::NEEDED_KEY] = true;
        if ($return !== null && $return !== '') {
            $_SESSION[self::RETURN_KEY] = $return;
        } else {
            unset($_SESSION[self::RETURN_KEY]);
        }
        $this->sendToAddAddress();
    }

    /**
     * Called from the plugin's init script on every storefront page (v1.0.8).
     *
     * A customer who signed in with no usable address and then wandered off
     * without adding one is brought back to the Add Address page. Through
     * v1.0.7 core did this by itself, because the placeholder's country did
     * not exist; now that it does, the plugin has to.
     *
     * The init script reads the session flag first, so this costs one array
     * lookup for every visitor it does not concern.
     *
     * @return void
     */
    public static function holdForAddress()
    {
        if (empty($_SESSION[self::NEEDED_KEY])) {
            return;
        }
        if (empty($_SESSION['customer_id'])) {
            unset($_SESSION[self::NEEDED_KEY]);
            return;
        }
        // Still awaiting approval: they cannot buy, so the address can wait.
        // The flag stays. Core re-reads this value from the database on every
        // page (init_customer_auth), so the hold starts on the first page
        // after the account turns active.
        if (!empty($_SESSION['customers_authorization'])) {
            return;
        }

        $page = isset($_GET['main_page']) ? (string)$_GET['main_page'] : '';
        $open = [
            defined('FILENAME_ADDRESS_BOOK_PROCESS') ? FILENAME_ADDRESS_BOOK_PROCESS : 'address_book_process',
            defined('FILENAME_LOGOFF') ? FILENAME_LOGOFF : 'logoff',
            defined('FILENAME_LOGIN') ? FILENAME_LOGIN : 'login',
        ];
        $method = isset($_SERVER['REQUEST_METHOD']) ? (string)$_SERVER['REQUEST_METHOD'] : 'GET';
        if (in_array($page, $open, true) || $method === 'POST') {
            return;
        }
        // An ajax call or similar has no page to send anywhere.
        $script = isset($_SERVER['SCRIPT_NAME']) ? basename((string)$_SERVER['SCRIPT_NAME']) : '';
        if (!defined('FILENAME_ADDRESS_BOOK_PROCESS') || $script !== 'index.php') {
            return;
        }

        // Built without the constructor: a second attach() would make every
        // notifier reach this class twice.
        $gate = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $customer_id = $gate->customerId();
        if ($customer_id === 0) {
            return;
        }
        $state = $gate->addressState($customer_id);
        if ($state['default_usable']) {
            unset($_SESSION[self::NEEDED_KEY]);
            return;
        }
        if (!empty($state['usable'])) {
            $gate->makePrimary($customer_id, $state['usable'][0]);
            unset($_SESSION[self::NEEDED_KEY]);
            return;
        }

        $gate->sendToAddAddress();
    }

    /**
     * Called when an invited customer opens the invite link while signed in.
     *
     * Their account has just turned active, so this is the sign-in check done
     * now: a primary that points at the placeholder is repaired, and with no
     * usable address at all the customer is sent to the Add Address page --
     * in which case this redirects and does not return.
     *
     * @return void
     */
    public static function askForAddress()
    {
        if (!defined('FILENAME_ADDRESS_BOOK_PROCESS')) {
            return;
        }

        // Built without the constructor, as in holdForAddress().
        $gate = (new ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $gate->gate(null);
    }

    /**
     * @return void
     */
    protected function sendToAddAddress()
    {
        $GLOBALS['messageStack']->add_session(
            'addressbook',
            defined('SCF_ADDRESS_GATE_NEEDED') ? SCF_ADDRESS_GATE_NEEDED : 'Your account has no address on file. Please add your address to continue.',
            'caution'
        );
        zen_redirect(zen_href_link(FILENAME_ADDRESS_BOOK_PROCESS, '', 'SSL'));
    }

    /**
     * The logged-in, non-guest customer's id, or 0.
     */
    protected function customerId()
    {
        if (empty($_SESSION['customer_id'])) {
            return 0;
        }
        if (function_exists('zen_in_guest_checkout') && zen_in_guest_checkout()) {
            return 0;
        }
        return (int)$_SESSION['customer_id'];
    }

    /**
     * The customer's usable address ids (the country exists and there is a
     * street) and whether the stored primary is one of them. Read past the
     * storefront query cache, since this request may just have written them.
     *
     * @return array{usable: int[], default_usable: bool}
     */
    protected function addressState($customer_id)
    {
        global $db;

        $usable = [];
        $result = $db->Execute(
            "SELECT ab.address_book_id
               FROM " . TABLE_ADDRESS_BOOK . " ab
                    INNER JOIN " . TABLE_COUNTRIES . " c ON c.countries_id = ab.entry_country_id
              WHERE ab.customers_id = " . (int)$customer_id . "
                AND ab.entry_street_address <> ''
              ORDER BY ab.address_book_id",
            null, false, 0, true
        );
        while (!$result->EOF) {
            $usable[] = (int)$result->fields['address_book_id'];
            $result->MoveNext();
        }

        $result = $db->Execute(
            "SELECT customers_default_address_id
               FROM " . TABLE_CUSTOMERS . "
              WHERE customers_id = " . (int)$customer_id,
            1, false, 0, true
        );
        $default_id = $result->EOF ? 0 : (int)$result->fields['customers_default_address_id'];

        return ['usable' => $usable, 'default_usable' => in_array($default_id, $usable, true)];
    }

    /**
     * Make $address_id the customer's primary address, in the database and in
     * the session values login() set, and remove the placeholder row(s).
     */
    protected function makePrimary($customer_id, $address_id)
    {
        global $db;

        $result = $db->Execute(
            "SELECT entry_country_id, entry_zone_id
               FROM " . TABLE_ADDRESS_BOOK . "
              WHERE address_book_id = " . (int)$address_id . "
                AND customers_id = " . (int)$customer_id,
            1, false, 0, true
        );
        if ($result->EOF) {
            return;
        }

        $db->Execute(
            "UPDATE " . TABLE_CUSTOMERS . "
                SET customers_default_address_id = " . (int)$address_id . "
              WHERE customers_id = " . (int)$customer_id
        );

        // The placeholder this plugin (or Admin Add Customer) wrote: no street.
        // Its country is 0 on rows written before v1.0.8 and the store's own since.
        $placeholders = [];
        $rows = $db->Execute(
            "SELECT address_book_id
               FROM " . TABLE_ADDRESS_BOOK . "
              WHERE customers_id = " . (int)$customer_id . "
                AND entry_street_address = ''
                AND address_book_id <> " . (int)$address_id,
            null, false, 0, true
        );
        while (!$rows->EOF) {
            $placeholders[] = (int)$rows->fields['address_book_id'];
            $rows->MoveNext();
        }
        if (!empty($placeholders)) {
            $db->Execute(
                "DELETE FROM " . TABLE_ADDRESS_BOOK . "
                  WHERE customers_id = " . (int)$customer_id . "
                    AND address_book_id IN (" . implode(',', $placeholders) . ")"
            );
        }

        $old_default = (int)($_SESSION['customer_default_address_id'] ?? 0);
        $_SESSION['customer_default_address_id'] = (int)$address_id;
        $_SESSION['customer_country_id'] = (int)$result->fields['entry_country_id'];
        $_SESSION['customer_zone_id'] = (int)$result->fields['entry_zone_id'];
        foreach (['sendto', 'billto'] as $key) {
            if (isset($_SESSION[$key]) && ((int)$_SESSION[$key] === $old_default || in_array((int)$_SESSION[$key], $placeholders, true))) {
                $_SESSION[$key] = (int)$address_id;
            }
        }
    }
}
}
