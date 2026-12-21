<?php
/**
 * Social Contact Footer -- storefront request handling.
 *
 * Loaded at autoload breakpoint 178 (see the plugin's auto_loaders config).
 * All of the work lives in the plugin's extra_functions file; this script only
 * decides whether there is anything to do.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

if (!function_exists('scf_handle_request')) {
    // extra_functions did not load for some reason; do nothing rather than
    // taking the storefront down with a fatal error.
    return;
}

// An invited customer who has not added an address yet is kept on the Add
// Address page (v1.0.8). One session lookup for everybody else.
if (!empty($_SESSION['scf_address_gate_needed']) && class_exists('zcObserverScfAddressGate', false)) {
    zcObserverScfAddressGate::holdForAddress();
}

if (isset($_GET['scf_confirm']) || isset($_GET['scf_unsubscribe'])
    || isset($_GET['scf_activate']) || isset($_POST['scf_action'])
) {
    scf_handle_request();
}

// An invited customer who signed in before opening the invite link is told,
// at the top of every page, why they cannot buy yet and how to get the link
// again. Last, so it follows every redirect made above and lands on the page
// that is actually drawn. Two session lookups for everybody else: 3 is core's
// "may browse, may not buy", the state an invitation creates.
if (!empty($_SESSION['customer_id'])
    && (int)($_SESSION['customers_authorization'] ?? 0) === 3
    && function_exists('scf_pending_notice')
) {
    scf_pending_notice();
}

// An invited customer whose account is approved, by any route, has their
// invitation closed (v1.0.9). Asked once per sign-in.
if (!empty($_SESSION['customer_id'])
    && (int)($_SESSION['customers_authorization'] ?? 0) === 0
    && (int)($_SESSION['scf_invite_settled'] ?? 0) !== (int)$_SESSION['customer_id']
    && function_exists('scf_settle_invitation')
) {
    scf_settle_invitation();
}
