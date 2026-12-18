<?php
/**
 * Social Contact Footer -- the "new invite link" E-Mail, for Preview Email.
 *
 * Preview Email (Tools > Preview Email, a separate plugin) reads every
 * installed plugin's <version>/email_preview/*.php. The entry below builds its
 * message with scf_compose_new_link_email(), the same function the storefront
 * sends it with; only the links are samples, so what the store owner previews
 * is the real E-Mail.
 *
 * The zen_mail() call that sends it is marked "Preview Email:
 * scf_invite_new_link", and a harness checks that the key is defined here and
 * that this definition and the sender produce the same message.
 *
 * Without Preview Email installed nothing ever includes this file.
 *
 * @package  SocialContactFooter
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// Guarded inside: this file can be included more than once.
require_once dirname(__DIR__) . '/shared/invite_new_link.php';

if (!function_exists('scf_preview_sample_link')) {
    /**
     * A sample storefront link of the shape the real message carries.
     *
     * @param string $parameter  scf_activate or scf_unsubscribe
     * @return string
     */
    function scf_preview_sample_link($parameter)
    {
        $server = defined('HTTP_CATALOG_SERVER') ? HTTP_CATALOG_SERVER : (defined('HTTP_SERVER') ? HTTP_SERVER : 'https://www.example.com');

        return $server . (defined('DIR_WS_CATALOG') ? DIR_WS_CATALOG : '/')
            . 'index.php?main_page=index&' . $parameter . '=' . str_repeat('0123456789abcdef', 2) . '01234567';
    }
}

return [
    [
        'key' => 'scf_invite_new_link',
        'group' => 'Social Contact Footer',
        'sort' => 13,
        'label' => 'New Invite Link',
        'describe' => 'Sent when an invited subscriber signs in before opening the link in their invitation and presses E-Mail Me a New Link. It carries a fresh link that replaces the earlier one; the password is not changed.',
        'module' => 'social_contact_footer_invite',
        'page_base' => 'index',
        'build' => static function (array $def): array {
            // The storefront wording, in the admin's language when the plugin
            // has it. scf_storefront_text() falls back to English otherwise.
            if (function_exists('preview_email_load_plugin_language')) {
                preview_email_load_plugin_language('SocialContactFooter', 'catalog/includes/languages/', 'social_contact_footer', 'extra_definitions');
            }

            $customer = function_exists('preview_email_sample_customer') ? (array)preview_email_sample_customer() : [];
            $address = trim((string)($customer['email'] ?? ''));
            if ($address === '') {
                $address = 'sample.customer@example.com';
            }

            $mail = scf_compose_new_link_email(
                scf_preview_sample_link('scf_activate'),
                scf_preview_sample_link('scf_unsubscribe'),
                'HTML'
            );

            $notes = ['The links are samples and will not activate or unsubscribe anything.'];
            if (substr((string)($mail['block']['EMAIL_LOGO_FILE'] ?? ''), -10) === 'spacer.png') {
                $notes[] = 'No header image is uploaded for this plugin\'s E-Mails, so the real message has nothing at the top. One can be added on Tools > Footer Newsletter Subscribers.';
            }

            return [
                'subject' => $mail['subject'],
                'text' => $mail['text'],
                'block' => $mail['block'],
                'to_name' => $address,
                'to_email' => $address,
                'notes' => $notes,
            ];
        },
    ],
];
