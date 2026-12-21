# Changelog

All notable changes to this project are recorded here. This project follows
[Semantic Versioning](https://semver.org/).

## [1.1.0] — 2026-12-20

Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
No other changes.

Upgrading: put the v1.1.0 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings and subscribers are kept.

## [1.0.9] — 2026-12-18

For the invited customer who signs in before opening the invite link, and for
what the subscribers page says about an invitation. No new settings, no
database change, and nothing to do after upgrading.

### Fixed

- **An invited customer who signs in before opening the invite link is no
  longer left guessing.** The invitation carries a password as well as the
  link, and somebody who used the password first could browse but not buy,
  with nothing on the store saying why. A notice at the top of every page now
  says the account is not active yet and names the address the invitation
  went to, with an **E-Mail Me a New Link** button. The new link replaces the
  earlier one and the password does not change. For five minutes after any
  link has gone out the notice says so and the button is left off. Where a
  template keeps a menu bar fixed over the top of the window on a phone, as
  responsive_classic does, the notice makes room for the bar.
- **Opening the invite link while signed in now says the account is active
  and asks for an address.** It used to end on My Account with no message,
  and checkout could then start from the blank placeholder address. The
  address is also asked for after Zen Cart's own activation link on v2.2 and
  later.
- **The Account column says Invited while an invitation is open.** It said
  Registered as soon as the pending account existed, so "Invited 3 minutes
  ago" never showed on the rows that offer **Send the Invitation Again**.
- **Send the Invitation Again is no longer offered for an account that is
  already active.** An invited account can become active without the invite
  link: through Zen Cart's own activation link (v2.2 and later, when the store
  asks new customers to confirm their email address), or because you approved
  the customer on the Customers page. The plugin was not told, kept offering
  the re-send, and a re-send replaced the password the customer was already
  using. The subscribers page now goes by the customer account itself: the
  row says Registered, the button is gone, and the unused invite link stops
  working.

### Added

- The new-link message has a definition for the Preview Email plugin, built
  by the same code that sends it.

Upgrading: put the v1.0.9 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings and subscribers are kept.

## [1.0.8] — 2026-12-15

Fixes from a full test of the plugin on Zen Cart v1.5.8 through v3.0.0. No new
settings, and nothing to do after upgrading.

### Fixed

- **The CSV import works again.** Importing a list stopped with an error after
  the first new address on PHP 8, and on PHP 7.4 it sent each imported person
  an email with placeholder text and no confirmation link. The import's email
  wording was defined for the storefront only; it is now defined for the admin
  too.
- **Tools > Send Email no longer fails on some databases.** The subscriber
  table was created with the database's default collation. Where that differs
  from the one Zen Cart gives its own tables, the two newsletter audiences
  failed with "Illegal mix of collations" and took the Send Email page and the
  Newsletter Manager with them. Install and Upgrade now give the table the
  collation of the customers table.
- **Disabling the plugin no longer breaks Tools > Send Email.** The audiences
  named a table constant that stops existing while the plugin is disabled.
  They now name the table itself and keep working.
- **Signing up from a product page returns you to that product.** The visitor
  was sent back to the page type only, which for a product is "product not
  found". The rest of the address (product, category, EZ-Page) now comes back
  with them.
- **No more PHP warnings when an invited customer signs in.** The placeholder
  address an invitation creates now carries the store's own country, so Zen
  Cart can read it. The customer is still taken to Add Address at sign-in and
  kept there until they add one. Upgrading repairs the placeholders of
  customers already invited.
- **The footer form leaves a confirmed subscriber's settings alone.**
  Entering a confirmed address again answers that it is already subscribed
  and changes nothing. The README says how a subscriber changes between HTML
  and TEXT-Only.
- **Subscribers without a customer account get the mail format they chose.**
  Zen Cart reads the format from customer accounts only, so they were always
  sent text. The plugin now supplies their choice for its own emails and for
  newsletters.
- **The confirm and unsubscribe links in HTML emails work.** In the HTML
  version of the confirmation and welcome messages the link lost its token
  (the "&" in it was encoded twice), so clicking it did nothing. The text
  version was not affected.
- **A store name with an ampersand shows correctly** in the footer and in
  email subjects, instead of "&amp;".
- **The "Your account is now active" message appears on the login page** after
  an invitation is accepted. It was written to the footer block, which is
  hidden on that page by default.
- **The newsletter header image survives an upgrade.** It is copied from the
  previous version's folder.
- **The subscriber export is safe to open in a spreadsheet:** an address that
  starts with =, +, - or @ is written as text.

### Changed

- The reply to a confirmed address entered again now reads "That address is
  already subscribed."
- The README says to delete the plugin folder after uninstalling, and what
  disabling (as opposed to uninstalling) does.

Upgrading: put the v1.0.8 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings and subscribers are kept.

## [1.0.7] — 2026-12-09

Plugin Manager only. Nothing changes on the storefront or in the settings.

### Fixed

- **The plugin's name in Plugin Manager follows the setting on v1.5.8, v2.0
  and v2.1.** The name reads "Social Contact Footer - Mod Not Turned On"
  while the plugin is installed but *Enable Social Contact Footer?* is off,
  and plain "Social Contact Footer" once it is on. Before, the name never
  changed on those releases: the check lived in an admin `extra_functions`
  file, which Zen Cart v1.5.8 through v2.3 load before the settings are read,
  so it never saw the setting. It is now an admin observer
  (`admin/includes/classes/observers/auto.social_contact_footer_admin.php`),
  which every supported release builds after the settings are read. v2.2 and
  later were not affected, because they refresh the name by themselves.

Upgrading: put the v1.0.7 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings and subscribers are kept.

## [1.0.6] — 2026-12-02

Nothing changes on the storefront or in the settings.

### Changed

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=social_contact_footer_readme`); it is no longer a public
  file under `zc_plugins/`. The same README.md is at the root of the download.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading: put the v1.0.6 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager. Your settings and subscribers are kept.

## [1.0.5] — 2026-10-29

### Fixed

- **An invited customer's first sign-in showed a confusing message.** An
  invitation creates the account with an empty placeholder address, and Zen
  Cart sent the new customer to edit it with "Sorry, but we no longer accept
  billing or shipping addresses in """. Now they're sent to add their address
  with "Your account has no address on file. Please add your address to
  continue." Their first address replaces the placeholder, becomes their
  primary address, and they go on to the page they were heading for. A
  customer who already added an address while the placeholder stayed primary
  is repaired automatically at sign-in, with no extra step.

### Changed

- **The default icon heading is now "Follow Us"** (it was "Follow us"). Stores
  that typed their own heading are unaffected.
- **The Forum Thread button and the docs link the current support thread**,
  https://www.zen-cart.com/threads/207241, instead of the old forum address.

## [1.0.4] — 2026-10-27

Plugin Manager only. Nothing changes on the storefront or in the settings.

### Changed

- **New Settings button in Plugin Manager.** Once the plugin is installed, its
  info panel has a Settings button that opens Configuration > Social Contact
  Footer directly. It isn't shown before Install or after Uninstall, and it
  works on every supported release (v1.5.8 through v3.0.0): the installer
  saves the panel again at Install, Upgrade and Uninstall, because v1.5.8,
  v2.0 and v2.1 otherwise keep the panel they saw first.
- **The buttons are one row: ReadMe | Settings | Forum Thread | GitHub.**
  "Read Me" is now "ReadMe" and "Forum Support Thread" is now "Forum
  Thread". The buttons are a little narrower (8px side padding, 4px gaps), so
  all four fit on one line from a 1366px-wide window up and the Author line
  stays where it was.

## [1.0.3] — 2026-09-08

One markup change, no settings or behavior changes. Nothing looks different.

### Changed

- **The two footer headings — the icon heading and the newsletter heading — are
  now `<h2>` rather than `<h3>`.** The footer is a section of the page, so its
  headings belong one level under the page's `<h1>`. As `<h3>` they skipped a
  level on any page whose last heading before the footer was the `<h1>` itself
  (a shopping cart or contact page, typically), and accessibility checkers
  reported it on every such page. An `<h2>` can only ever follow the `<h1>` or
  something deeper, so it is correct whatever the store puts above the footer.
  The headings' size comes from `.scf-heading` in the stylesheet, not from the
  tag, so they render exactly as before. Found with axe-core and Siteimprove
  on myzencartzone.com.

## [1.0.2] — 2026-08-27

**Documentation only. No code behavior changes at all** — if 1.0.1 is running
happily, nothing here will look different on your storefront or in your admin.
It is published because two of the corrections are in `changelog.txt`, which
ships inside the plugin, and one is in a code comment.

### Fixed

- **The changelog described a red banner in the Plugin Manager info panel.
  There has never been one.** The notice that appears when the plugin is
  switched off is the **Mod Not Turned On** suffix on the plugin *name*, and
  that is the only place it can be: on Zen Cart v1.5.8, v2.0 and v2.1 the
  plugin description is written by the INSERT that first creates the row and
  never refreshed, so anything state-dependent placed there would freeze on the
  first scan and never clear. The banner was designed, reasoned about, and
  dropped for that reason — but three documents and a code comment went on
  describing it.
- **`docs/COMPATIBILITY.md` explained the `#D9534F` contrast reasoning as if it
  applied to that banner.** It has been rewritten to describe where those reds
  actually are: `#CE4844` on the Delete button face (4.53:1 with white text)
  and `#b03a37` for its hover state and for the *Unsubscribed* status
  (5.99:1 on white). It also cited a test file that no longer exists.
- **The footer observer's notes said `NOTIFY_FOOTER_AFTER_NAVSUPP` arrived in
  Zen Cart v2.2.0.** It is present from v2.1.0. Checked against the v1.5.8,
  v2.0, v2.1, v2.2, v2.3 and v3.0 source trees rather than taken from release
  notes. Nothing about which notifiers the plugin observes has changed — only
  the comment describing them.

## [1.0.1] — 2026-08-26

A patch release. Worth taking if you are on 1.0.0, mainly for the corrected
Plugins Library id — without it Plugin Manager cannot tell you about future
updates.

### Added

- **`pluginId` is correct: `2447`.** The 1.0.0 uploaded to the Plugins Library
  carried `2249`, which belongs to an unrelated plugin — *Free Shipping Options
  Clone*. Plugin Manager writes this to `plugin_control.zc_contrib_id` and asks
  the version server about it, so on a 1.0.0 store the update check has been
  asking after somebody else's shipping module.

  If you installed 1.0.0 on Zen Cart **v1.5.8, v2.0 or v2.1**, upgrading in
  place will not repair that by itself: those releases write `zc_contrib_id`
  only when the row is first created and refresh nothing but `infs` afterwards.
  To clear it, remove the `zc_plugins/SocialContactFooter/` directory, open
  Plugin Manager once so the stale row is swept away, then upload 1.0.1. Zen
  Cart v2.2 and later rewrite the value on every scan and need nothing done.

  This affects only the update notice. The plugin itself works either way.

### Fixed

- **A subscriber's address reached the admin message stack unescaped.** The
  invitation and re-invitation confirmations put the address straight into the
  message shown on **Tools → Footer Newsletter Subscribers**. All three call
  sites now pass it through `zen_output_string_protected()`.

  **This was not exploitable, and no action is needed beyond upgrading.** Both
  paths that can store an address — the storefront form and the CSV import —
  validate it with `zen_validate_email()`, which does not admit `<` or `>`, and
  the message is rendered as text content rather than inside an attribute. The
  escaping is defense in depth: it is what should have been there, and it keeps
  the message safe if an address ever reaches the table from somewhere that
  does not validate.
- **The *Newsletter Subscribers: No Account Yet* audience listed everyone.** The
  query had no exclusion clause, so it returned the same rows as
  *Everyone* — a store owner picking it would have mailed people who already had
  an account. It now excludes any address present in `customers`.
- **A storefront subscribe could fatal on PHP 8.** `shared/email_header.php`
  read `HTTP_SERVER` and `DIR_WS_CATALOG` without checking they were defined.
  An undefined constant is a fatal error on PHP 8, not a notice.

### Changed

- **Optional header image on this plugin's three emails.** The confirmation
  request, the welcome message and the registration invitation carry no image at
  all unless the store owner adds one under **Newsletter E-Mail Header Image**.
  The store's own `email/header.jpg` is never read and never written — other
  mail the store sends is unaffected.
- **American spelling, and Zen Cart's "E-Mail".** Eleven British spellings and
  two capitalized `Email` labels were corrected across the plugin and the docs.
  The contact icon's label and the admin heading changed with them.

### Documentation

- `docs/COMPATIBILITY.md` records why upstream Zen Cart PR #7953 does not affect
  this plugin, and how `plugin_control.name` is refreshed differently on
  v1.5.8/v2.0/v2.1 than on v2.2 and later.
- `readme.html` no longer refers to an "Email field" that does not exist — that
  network is derived from the store's own owner address and has no setting.
- `docs/CONFIGURATION.md` no longer describes a name field on the storefront
  form. There has not been one since before 1.0.0 was released.

## [1.0.0] — 2026-08-02

Initial release. Runs on Zen Cart v1.5.8 through v3.0.0 and PHP 7.4 through
8.5 from a single codebase.

The plugin exists to put a store's social-media accounts and blog in front of
its customers. The newsletter signup is an addition rather than the point.

### Storefront

- **Off on a fresh install.** The master switch defaults to `false`, so a
  half-configured block never goes live while the owner is still setting it up.
  While it is off, Plugin Manager shows **Mod Not Turned On** beside the plugin
  name — so an unfinished setup announces itself instead of looking like a
  broken plugin.
- Footer block rendered through `NOTIFY_FOOTER_AFTER_NAVSUPP` (Zen Cart v2.1+)
  with a `NOTIFY_FOOTER_END` fallback for older carts and older templates. No
  template file is edited or overridden.
- Twenty networks, each hidden until a link is supplied.
- Link fields ask only for the distinguishing part of an address — the page
  name, handle or subreddit — rather than a whole URL. A complete `https://`
  address still works where a profile does not fit the usual pattern.
- The contact icon is derived from the store's own Contact Us page or owner
  address, so there is nothing to type.
- On-site link forms are first-class: a Zen Cart page name, a store folder or a
  relative path is preferred over a full address.
- Blog line, separate from the newsletter, with wording built from the store
  name.
- Separate desktop and mobile icon sizes, four badge shapes, three color
  treatments, alignment, display order, link target, and an optional block
  background color.
- Appearance lives in a real stylesheet that a template can override by
  supplying its own copy; colors and fonts are inherited by design.

### Newsletter

- **Double opt-in, not optional.** Nothing is sent, no customer account is
  touched and the owner is not notified until the confirmation link is clicked.
- **Neither mail format is pre-selected**, and that is not configurable —
  pre-selecting one is not lawful in the United States. Enforced in the markup
  and again server-side, which refuses a submission with no format rather than
  defaulting to HTML.
- The Subscribe button does not appear until an address is entered and a format
  chosen, implemented as progressive enhancement so a visitor without
  JavaScript still gets a working form.
- The visible radio indicator is drawn by the stylesheet, because Zen Cart
  templates commonly hide native radio inputs; the real input is retained for
  submission, focus and screen-reader semantics.
- **No name field.** The form asks for an address and a format preference and
  nothing else. A single free-text name does not fit Zen Cart's own
  first-name/last-name convention, and nothing downstream uses one: mail goes to
  an address, and an invited customer enters their own details on registering.
- Honeypot plus dwell-time spam trap.
- Confirmed subscribers are mirrored onto matching customer accounts.
- Two Newsletter Manager audiences are registered at install, so subscribers who
  have no customer account are still reachable from **Tools → Newsletter and
  Product Notifications Manager**. Without them a subscriber can appear in the
  plugin's own table yet receive nothing, because Zen Cart's stock audience
  queries read the `customers` table alone. The two are named by whether the
  person holds an account, not by what they subscribed to: the footer's only
  signup is the newsletter, so there is no other kind of subscriber to
  distinguish them from.
- Every subscriber-facing email carries an unsubscribe link, and unsubscribe
  links also appear in the admin CSV export.
- Every subscriber-facing email asks the reader to add the sending address to
  their address book.

### Admin

- **Tools → Footer Newsletter Subscribers**: filtering, search, status changes,
  deletion, CSV export including unsubscribe URLs.
- **Optional newsletter email header image.** These three emails carry no image
  at all unless the owner uploads one — not the store logo, nothing. Uploaded
  from the subscribers page into the plugin's own `email/` directory; 550 × 110
  is the size to aim for, and the accepted formats are the five Zen Cart's
  `zc_plugins/.htaccess` will actually serve. Applies to these emails only: the
  store's own header file is never touched and every other email it sends is
  unchanged.
- **CSV import**, with a printable sign-up sheet (portrait, `pdf/`) for
  collecting addresses on paper. Imported people are created *pending* and sent
  the same confirmation request the footer form sends; there is no way to
  bulk-import an already-subscribed person, matching the store owner's own Admin
  Add Customer plugin. Rows are skipped and reported when the address is
  missing, malformed, duplicated in the file, or already known — an import
  cannot resurrect somebody who unsubscribed.
- Both admin pages set a **1.2rem floor** on every piece of text, including form
  controls and `code` spans, which browsers and Bootstrap would otherwise leave
  smaller. The Configuration page is styled through a plugin-supplied
  `configuration_*.php` that prints nothing unless this plugin's own group is
  the one on screen.
- The subscribers list no longer has a Name column; nothing collects a name.
- **Invite Registration**: confirmed subscribers with no customer account can be
  invited to open one, singly or in batches of up to fifty. The invitation
  creates a pending account — able to browse, not able to order — sets a
  generated password, and emails it with a single link that activates the
  account and lands on the login page. The account is unusable until that link
  is followed, so an ignored invitation changes nothing. Once sent, the row
  offers **Send the Invitation Again** — with a fresh password and link, since
  the original password was hashed and never kept — until the subscriber
  accepts. The re-send is its own message, stating that the earlier password and
  link no longer work, so a subscriber holding both knows which to use. The
  *Account* column shows when the last one went out, the confirmation warns
  harder inside ten minutes, and every writing button on the page ignores a
  second click while the first is in flight.
- Wording follows Zen Cart's own **E-Mail** spelling throughout the storefront
  and admin.
- Self-contained `readme.html`, linked with the GitHub project page as buttons
  in the Plugin Manager info panel. Both work before installation, and need no
  core file changes.
- Idempotent installer: values belong to the store owner and are never reset by
  an upgrade, while labels, help text and ordering are refreshed. Retired
  settings are removed automatically. The subscriber table survives an
  uninstall unless the owner opts out.

### Verified

- Zen Cart API: 58 core symbols checked against all six release branches.
- PHP: lint and the full harness suite on 7.4, 8.0, 8.1, 8.2, 8.3, 8.4, 8.5.
- Accessibility: WCAG 2.1 AA, with one documented brand-color deviation.

[1.1.0]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.1.0
[1.0.9]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.9
[1.0.8]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.8
[1.0.7]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.7
[1.0.6]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.6
[1.0.5]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.5
[1.0.4]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.4
[1.0.3]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.3
[1.0.2]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.2
[1.0.1]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.1
[1.0.0]: https://github.com/dbltoe/Social_Contact_Footer/releases/tag/v1.0.0
