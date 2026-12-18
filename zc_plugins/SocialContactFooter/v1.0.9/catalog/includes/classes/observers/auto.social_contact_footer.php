<?php
/**
 * Social Contact Footer -- storefront output observer.
 *
 * Auto-loaded and instantiated by `includes/init_includes/init_observers.php`
 * at autoload point 175, on every supported Zen Cart release. The filename
 * (`auto.social_contact_footer.php`) and the class name below must stay in
 * step: Zen Cart derives the expected class as
 * 'zcObserver' . base::camelize('social_contact_footer', true).
 *
 * Two notifiers are observed so the block lands in a sensible place whatever
 * the shop is running:
 *
 *   NOTIFY_FOOTER_AFTER_NAVSUPP  Fires inside tpl_footer.php. Present from ZC
 *                                v2.1.0 onward -- checked against the v1.5.8,
 *                                v2.0, v2.1, v2.2, v2.3 and v3.0 source trees,
 *                                not taken from the release notes. This is the
 *                                preferred spot: the block sits with the rest
 *                                of the footer.
 *   NOTIFY_FOOTER_END            Fires in tpl_main_page.php just before the
 *                                closing </body> tag. Present since long
 *                                before v1.5.8, and still present on v3.0.0,
 *                                so it is the dependable fallback for older
 *                                carts and for custom templates whose
 *                                tpl_footer.php predates the newer notifier.
 *
 * Whichever fires first wins; the second is ignored.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

class zcObserverSocialContactFooter extends base
{
    /**
     * Guards against emitting the block twice when both notifiers fire.
     *
     * @var bool
     */
    protected $rendered = false;

    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_HTML_HEAD_END',
            'NOTIFY_FOOTER_AFTER_NAVSUPP',
            'NOTIFY_FOOTER_END',
            'NOTIFY_EMAIL_DETERMINING_EMAIL_FORMAT',
        ]);
    }

    /**
     * A subscriber with no customer account gets the mail format they chose in
     * the footer (v1.0.8). Core looks only in the customers table, so without
     * this they were always sent the text version. $format is core's own
     * variable, passed by reference on every supported release.
     */
    public function updateNotifyEmailDeterminingEmailFormat(&$class, $eventID, $address, &$format = '', &$module = '')
    {
        if (function_exists('scf_subscriber_mail_format')) {
            $format = scf_subscriber_mail_format($address, $format, $module);
        }
    }

    /**
     * End of <head>: link the stylesheet, and the notice's script when an
     * invited customer's notice is on the page.
     *
     * This notifier is present in v1.5.8 and v3.0.0-dev alike, so the plugin's
     * appearance can live in a real, cacheable, template-overridable stylesheet
     * on every supported release rather than being dumped inline in the body.
     */
    public function updateNotifyHtmlHeadEnd($class, $eventID, $param1 = null)
    {
        // The invited customer's notice shows on every page, the ones the
        // block is switched off for included, so its script is linked first
        // and on its own (v1.0.9). Empty when the notice is not on this page.
        if (function_exists('scf_pending_notice_script')) {
            echo scf_pending_notice_script();
        }

        if (!function_exists('scf_block_is_visible') || !scf_block_is_visible()) {
            return;
        }

        echo scf_render_styles();
    }

    /**
     * Preferred hook: inside the footer (Zen Cart v2.2.0 and later).
     */
    public function updateNotifyFooterAfterNavsupp($class, $eventID, $param1 = null)
    {
        $this->emitBlock();
    }

    /**
     * Fallback hook: end of page (every supported release).
     */
    public function updateNotifyFooterEnd($class, $eventID, $param1 = null)
    {
        $this->emitBlock();
    }

    /**
     * @return void
     */
    protected function emitBlock()
    {
        if ($this->rendered) {
            return;
        }
        $this->rendered = true;

        if (!function_exists('scf_render_block')) {
            // The plugin's extra_functions file did not load -- fail quietly
            // rather than breaking the storefront.
            return;
        }

        echo scf_render_block();
    }
}
