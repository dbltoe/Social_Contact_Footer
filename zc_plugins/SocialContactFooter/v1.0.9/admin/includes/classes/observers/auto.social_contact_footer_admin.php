<?php
/**
 * Social Contact Footer -- keeps the Plugin Manager row telling the truth.
 *
 * `manifest.php` appends " - Mod Not Turned On" to the plugin name while
 * SCF_STATUS is not 'true'. That only works if the stored row is
 * refreshed from the manifest, and it is not refreshed everywhere:
 *
 *   v2.2, v2.3, v3.0   PluginManager::updatePluginControl() calls
 *                      upsertMany(), which refreshes name and description on
 *                      every scan.
 *   v1.5.8, v2.0, v2.1 the same method calls Eloquent's
 *                      upsert($values, ['id'], ['infs']) -- only `infs` is
 *                      rewritten. `name` is written by the INSERT that first
 *                      created the row and never again.
 *
 * On those three releases the notice would therefore be permanent, so this
 * observer compares the stored name with what the current setting implies and
 * corrects it when they differ.
 *
 * Why an observer and not an extra_functions file (which is where this lived
 * through v1.0.6): Zen Cart v1.5.8 through v2.3 load a plugin's admin
 * extra_functions in application_bootstrap.php, before init_db_config_read.php
 * has defined the configuration constants, so a check there never sees
 * SCF_STATUS and never does anything. Admin observers are constructed by
 * init_observers.php, after the configuration is read and before the Plugin
 * Manager builds its table, on v1.5.8 through v3.0.0 -- so the page renders
 * the corrected value on the same request.
 *
 * Cost: one indexed SELECT on the Plugin Manager page only, and an UPDATE just
 * on the visit after the setting changes. Nothing on any other page.
 *
 * The class name must be 'zcObserver' . camelize('social_contact_footer_admin'), and the
 * file needs no auto_loader entry: init_observers.php finds it by itself, and
 * a second include would be a fatal "Cannot redeclare class".
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

class zcObserverSocialContactFooterAdmin extends base
{
    /**
     * The plugin_control.unique_key this plugin owns -- its directory name
     * under zc_plugins/.
     */
    const PLUGIN_KEY = 'SocialContactFooter';

    /**
     * The name with no notice appended. Must match manifest.php exactly.
     */
    const PLUGIN_BASE_NAME = 'Social Contact Footer';

    /**
     * Appended while the plugin is installed but switched off. Plain text: the
     * column is varchar(64) and echoed unescaped.
     */
    const PLUGIN_OFF_SUFFIX = ' - Mod Not Turned On';

    public function __construct()
    {
        $this->syncPluginName();
        $this->attach($this, ['NOTIFY_EMAIL_DETERMINING_EMAIL_FORMAT']);
    }

    /**
     * A subscriber with no customer account gets the mail format they chose in
     * the footer (v1.0.8): for the confirmation request an import sends, and
     * for a newsletter sent to this plugin's audiences. See
     * scf_subscriber_mail_format() in shared/email_header.php.
     */
    public function updateNotifyEmailDeterminingEmailFormat(&$class, $eventID, $address, &$format = '', &$module = '')
    {
        if (function_exists('scf_subscriber_mail_format')) {
            $format = scf_subscriber_mail_format($address, $format, $module);
        }
    }

    /**
     * Correct plugin_control.name if it disagrees with the current setting.
     *
     * @return void
     */
    public function syncPluginName()
    {
        global $db;

        // Only the Plugin Manager displays this column, so only that page needs
        // to pay for the check.
        $page = isset($_GET['cmd']) ? (string)$_GET['cmd'] : '';
        if ($page !== 'plugin_manager') {
            return;
        }

        if (!defined('TABLE_PLUGIN_CONTROL') || !defined('SCF_STATUS')
            || !isset($db) || !is_object($db)) {
            return;
        }

        $expected = self::PLUGIN_BASE_NAME;
        if (SCF_STATUS !== 'true') {
            $expected .= self::PLUGIN_OFF_SUFFIX;
        }

        $result = $db->Execute(
            "SELECT name FROM " . TABLE_PLUGIN_CONTROL . "
              WHERE unique_key = '" . zen_db_input(self::PLUGIN_KEY) . "'
              LIMIT 1"
        );

        // No row yet: nothing to correct.
        if ($result->EOF || $result->fields['name'] === $expected) {
            return;
        }

        $db->Execute(
            "UPDATE " . TABLE_PLUGIN_CONTROL . "
                SET name = '" . zen_db_input($expected) . "'
              WHERE unique_key = '" . zen_db_input(self::PLUGIN_KEY) . "'
              LIMIT 1"
        );
    }
}
