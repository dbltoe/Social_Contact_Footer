<?php
/**
 * Social Contact Footer -- the "new invite link" E-Mail.
 *
 * An invited subscriber's account is pending until they open the link in
 * their invitation. One who signs in with the E-Mailed password first is told
 * so on every page, with an "E-Mail Me a New Link" button (see the storefront
 * function file). This is the message that button sends.
 *
 * Shared, because two places build it: the storefront sends it, and the admin
 * shows it in Preview Email (email_preview/social_contact_footer.php). Both
 * call scf_compose_new_link_email(), so the preview is the E-Mail and the two
 * cannot drift apart.
 *
 * The guards let both sides require this file in the same request.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// scf_store_name() and the header-image block.
require_once __DIR__ . '/email_header.php';

if (!function_exists('scf_storefront_text')) {
    /**
     * One of the plugin's storefront language strings.
     *
     * Zen Cart's own loader defines these on the storefront. Two cases are
     * left over, and both are answered from the plugin's English file: the
     * admin, which never loads the storefront file, and a store whose
     * translated copy predates a string. A notice or an E-Mail with no words
     * in it is worse than one in English.
     *
     * @param string $key
     * @return string  '' only when the English file has no such string either.
     */
    function scf_storefront_text($key)
    {
        static $english = null;

        if (defined($key)) {
            return (string)constant($key);
        }

        if ($english === null) {
            $file = dirname(__DIR__) . '/catalog/includes/languages/english/extra_definitions/lang.social_contact_footer.php';
            $loaded = is_file($file) ? (require $file) : [];
            $english = is_array($loaded) ? $loaded : [];
        }

        return isset($english[$key]) ? (string)$english[$key] : '';
    }
}

if (!function_exists('scf_compose_new_link_email')) {
    /**
     * Build the "new invite link" E-Mail from its three facts.
     *
     * No database and no session: what goes out depends only on what is
     * passed in and on the store's own settings, which is what lets Preview
     * Email call this with sample links and show the real message.
     *
     * The placeholders follow the plugin's other subscriber messages: %1$s
     * store name, %2$s the link, %3$s the unsubscribe link, %4$s the address
     * these messages are sent from.
     *
     * An HTML part is supplied only for a subscriber who chose HTML, with the
     * owner's header image or nothing at the top, as in every other message
     * this plugin sends.
     *
     * @param string $activationUrl   The new invite link, with a plain "&".
     * @param string $unsubscribeUrl  The subscriber's permanent opt-out link.
     * @param string $format          HTML|TEXT, the subscriber's own choice.
     * @return array{subject: string, text: string, block: array, from_name: string, from_address: string, module: string}
     */
    function scf_compose_new_link_email($activationUrl, $unsubscribeUrl, $format)
    {
        $storeName = scf_store_name();
        $fromAddress = defined('EMAIL_FROM') ? (string)EMAIL_FROM : '';

        $block = [];
        if ($format === 'HTML') {
            $block = scf_header_image_block();
            $block['EMAIL_MESSAGE_HTML'] = sprintf(
                scf_storefront_text('SCF_EMAIL_NEW_LINK_HTML'),
                zen_output_string_protected($storeName),
                zen_output_string_protected($activationUrl),
                zen_output_string_protected($unsubscribeUrl),
                zen_output_string_protected($fromAddress)
            );
        }

        return [
            'subject' => sprintf(scf_storefront_text('SCF_EMAIL_NEW_LINK_SUBJECT'), $storeName),
            'text' => sprintf(
                scf_storefront_text('SCF_EMAIL_NEW_LINK_TEXT'),
                $storeName,
                $activationUrl,
                $unsubscribeUrl,
                $fromAddress
            ),
            'block' => $block,
            'from_name' => $storeName,
            'from_address' => $fromAddress,
            // The invitation's own module name: Zen Cart has no template of
            // that name, so the message is laid out by the store's default
            // E-Mail template, exactly like the invitation it follows.
            'module' => 'social_contact_footer_invite',
        ];
    }
}
