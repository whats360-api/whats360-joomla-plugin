# Changelog

All notable changes to Whats360 Order Alerts for Joomla. The published package files carry the earlier name: `pkg_notivane-<version>.zip`.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package follows [Semantic Versioning](https://semver.org/).

Dates are the dates recorded for the build or the upload. Where no date is recorded, this file says so.

## [1.5.23] - December 9, 2026

The automatic retry could not send anything. The check that decides whether a row was already sent threw on every call, and the throw was read as "already sent", so every retry closed itself without an attempt. This build fixes that check, and a check it cannot read now leaves the row alone instead of closing it.

### Fixed
- A retry sends. `Retry::alreadySent()` in `src/Service/Retry.php` passed cast expressions - `(string) $row->event`, `(int) $row->order_id` and two more - to `Joomla\Database\DatabaseQuery::bind()`, whose value parameter is by reference. PHP 8 refuses an expression there, so the call threw before the query ran, the method's `catch (\Throwable)` returned `true`, and every retry was closed as "this order, this event and this number already received a message" without a single attempt. The four values go into local variables first, and the query runs.
- A check that cannot be read is no longer read as "already sent". `alreadySent()` returns `bool|null`: `true` means a message went out, `false` means none did, `null` means the answer could not be read. On `null` the row is left exactly as it was - no status, no attempts, no next try - the reason goes to the Joomla log, and the screen says nothing was sent now.
- Both routes go through that one check and both are fixed: the scheduled task, "Send again" on one row, and "Send every failed message again".

### Unchanged
- No SQL change, no table change, no column change, no settings change, no template change and no screen change. Rows the old code already marked as given up stay as they are; pressing "Send again" on one of them now really tries.
- Everything else is byte-identical to 1.5.22.

### Package
- File `pkg_whats360_order_alerts-1.5.23.zip`, 163,436 bytes, MD5 `afe22ccb5c4eec7d818935fa3d173f3e`, SHA-256 `d87e5255eea55d7d1b39623a81e6f1dca93e51ec0419fd16b847c3c743ee4b5d`.
- Eight entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, the package language file, then `plg_system_whats360` 1.5.23, `plg_hikashop_whats360` 1.5.23 and `com_notivane` 1.1.3.
- The `updates.xml` inside the package announces 1.5.23 and points at https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip. The file served at the update address the manifest declares announced 1.5.15 at the time of the release; it was corrected afterwards and now serves 1.5.23, the same version and download address as the package copy.

### Tested on this build
- The six acceptance checks passed on this package's SHA-256: the security check 13/13, the 26 scenarios of the check list, the code review (10 findings, 9 closed, one open and recorded as a known limit), a real order placed from the storefront with its log row and a refused repeat, clean install with uninstall, reinstall and upgrade on Joomla 6.2.2 with HikaShop 6.8.3, and a message that arrived in the Whats360 inbox with the provider id in the log matching it.
- The GitHub release asset and the GitHub Pages copy both download as 163,436 bytes with the SHA-256 above, and the ZIP holds the eight entries listed above.
- Not verified on this build: Joomla 5, HikaShop versions other than 6.8.3, and the AI model list. At the time of the release the update file served at the update address still announced 1.5.15, so an installed site was not offered 1.5.23; that was corrected afterwards.

## [1.5.22] - December 9, 2026

The automatic retry task never ran. This build fixes the one line that stopped it, and nothing else.

### Fixed
- The scheduled retry task runs. `onExecuteTask()` in `src/Extension/Whats360.php` takes its parameter as `EventInterface $event`. Without the type hint Joomla registers the method as a legacy listener, which unpacks the event arguments by position, so the method received the task object instead of the event, returned at its first guard and never reported a result: `com_scheduler` recorded exit code 1 (RUNNING) on every run since 1.5.18, and no retry pass ever executed. The routine name `plg_system_whats360.retry` is unchanged, so existing scheduler rows start working as they are.

### Unchanged
- Nothing else changed: the templates, the screens, the settings, the send path, the log columns and the language files are byte-identical to 1.5.21.

### Package
- File `pkg_whats360_order_alerts-1.5.22.zip`, 162,136 bytes, MD5 `89e1ec431888c77b953793aafa2fc32c`, SHA-256 `6e82f3dc5d98b7122ba0c30b78c83ffc675debfc3b3f47770d2b536d8208748e`.
- Eight entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, the package language file, then `plg_system_whats360` 1.5.22, `plg_hikashop_whats360` 1.5.22 and `com_notivane` 1.1.3.
- No test row is recorded for this build. The six acceptance checks were run on 1.5.23, which is this build plus the retry check in the entry above.
- The update file served at the update address the manifest declares was not updated for 1.5.22 and still announces 1.5.15.

## [1.5.21] - December 9, 2026

A site that installed the package for the first time did not get the automatic retry: the scheduled task was only added on an update. This build adds it on install and closes the other findings of the review of 1.5.20.

### Fixed
- The automatic retry task is created on a fresh install. `scheduleTask()` ran only from `update()` in the installer script of `plg_system_whats360`, so a site that installed 1.5.18 or 1.5.19 directly had no task in `com_scheduler` at all, and the automatic retry never ran there. It now runs from `install()`, `update()` and `postflight()`, and adds nothing when a task of that type is already in the table, so the three call sites cannot produce two tasks.
- The send path refuses a saved address that is not a public host, which until now only the test button did. A HookURL or a base address on loopback, a private range or a reserved address is refused before any request leaves the server, on the order path too (`Sender::send()`), and the answer is cached per host for the request so an order with several recipients resolves it once.
- A retry sends the customer name the row was written with. The webhook's name field was empty on every repeated message because the name was never stored; the log table carries `customer_name` now, added to an existing table the same safe way `attempts` and `next_try` are.
- A duplicate check that cannot read the log table writes a warning to the Joomla log instead of passing in silence (`alreadyLogged()` and `sameTextSent()`).
- "Retry all" reports every row it tried, counts its result by the rows that went rather than by the rows that failed, and returns the per-row outcome.

### Changed
- The scheduler's task list names the routine in all three languages (`PLG_SYSTEM_WHATS360_TASK_RETRY`) instead of showing the language key.
- Three cleanups from the review: a dead assignment in `Sender::post()`, a dead branch in the AI model check, and a docblock on `runRetryTask()` that named a parameter the method does not take.

### Corrected
- The 1.5.18 entry below said the retry task "is created on install". It was created on update only. The sentence is corrected in place, and the fix itself is in this build.

Nothing else changed: the templates, the screens, the settings, the send path and the log columns are the same as in 1.5.20.

## [1.5.20] - December 9, 2026

A message about an order could carry the wrong number, the wrong total or no amount at all when the event that started it was a status change rather than the order's creation. This build reads those values from the order row itself, for all six events.

### Fixed
- The HikaShop bridge took `order_number`, `order_full_price` and `order_currency_id` from the event object. HikaShop raises its status events with an object that holds only the columns the save touched, so a message for a confirmed, shipped, delivered, cancelled or refunded order could go out with no number, a missing total or the wrong currency. `src/Extension/Whats360.php` in `plg_hikashop_whats360` now reads those three columns, and `order_lang`, from `#__hikashop_order` by the `order_id` the event carries; the event object supplies the order id and nothing else. One read serves all six events: `orderRow()` is called once, from `fire()`.
- The template engine filled `{order_number}` with the internal order id when the order had no number. An id where the shop's own number belongs reads to the customer as a mistake by the shop, so that fallback is gone and the placeholder stays empty (`src/Extension/Whats360.php` in `plg_system_whats360`, `values()`).
- `{order_total}` became `0.00` when no amount was available. It stays empty now unless the value is a real number.
- A total that cannot be read is left out of the message instead of being sent as zero, and a failed read of the order row is written to the Joomla log with the database's own message.

### Changed
- The log's reason column names the placeholders that had no value for that message, through the new `PLG_SYSTEM_WHATS360_REASON_EMPTY` key in en-GB, ar-EG and ar-AA, so an empty placeholder is visible in the log instead of being guessed at from the text that went out.

Nothing else changed: the templates, the screens, the settings, the retry task, the send path and the log columns are the same as in 1.5.19.

## [1.5.19] - December 9, 2026

The published 1.5.18 package did not contain four changes that were written for it and listed in its own entry below. This build ships them, and the build step that dropped them is gone.

### Fixed (the package)
- The log screen's retry buttons and the translated database error were not inside the published 1.5.18 package: the package script copied the previous component archive instead of building the current source. `com_notivane` is 1.1.3 now, built from the source, and carries the retry button on every failed row, the retry-all button with the count and the confirmation, the `COM_NOTIVANE_RETRY*` language keys, and `LogsModel`, which shows one translated sentence and sends the database's own text to the Joomla log.
- The translated failure headline (`src/Service/Api.php`, `codeMessage()`) and the first-run card with its two links on the Guide tab (`fields/guide.php`) were also missing from the published 1.5.18 package. Both are in this one.

### Changed
- The build packs every file of each of the three trees and, after building, compares each archive with the tree it came from, so a file left out of the build stops it instead of shipping silently.
- `com_notivane` is 1.1.3. Its manifest version moved with the change so an installed site and the checks that follow it can tell the new component from the old one.

Nothing else changed: the templates, the screens, the settings, the send path and the log columns are the same as in 1.5.18.

## [1.5.18] - December 9, 2026

### Added
- Each of the six order events has a complete default message of its own in each of the three languages, eighteen texts in all, so a fresh install can send a proper message for `order_created`, `order_confirmed`, `order_shipped`, `order_delivered`, `order_cancelled` and `order_refunded` without the owner writing anything. They share one short WhatsApp tone, the Egyptian Arabic is written in Egyptian and the `ar-AA` copy in formal Arabic, and they use the existing placeholders only: `{customer_name}`, `{order_number}`, `{order_total}`, `{order_currency}`, `{site_name}`.
- A note at the top of the event switches saying that only `order_created` is on after install, and that a new store sends nothing else until the other switches are turned on one by one.
- A note at the top of the Templates tab saying that an empty box sends the built-in text for that event, not the message on the Plugin tab.
- A check line under the token, the device, the HookURL, the Gemini key and the model, saying whether the saved value can work, drawn the same way on every screen (`src/Service/Notice.php`, `fields/check.php`).
- A "Draft every template" button next to the AI button: it writes a draft into every template box, each in its own language, keeps going when one fails, and lists each failure with the event and the language.
- The `delivered` event in the Stores tab listing.
- A retry button on every failed row in the log screen and a second button over the table that repeats every failed row: it shows how many rows it will send, asks for a confirmation, sends them one after another, keeps going when one fails, and reports how many succeeded and how many failed. Both send the text stored in the row to the address stored in the row and update that same row: no new row, no new event. They skip the same-text check, because a button press is a decision, and they never skip the already-sent check.
- The automatic retry: a task in Joomla's own scheduler (`com_scheduler`, type `plg_system_whats360.retry`) that repeats failed rows on its own. Transport and server failures only (no answer, a timeout, a 5xx), three attempts at most, rows from the last 24 hours, one pass at a time, and nothing at all when the switch is off. It is created on install and on update, and removed on uninstall. (Corrected in 1.5.21: it was created on update only, so a site that installed 1.5.18 or 1.5.19 directly had no task until an update ran. 1.5.21 adds it on install as well.)
- A switch for the automatic retry and a setting for the minutes between attempts, on the Plugin tab.
- A first-run card at the top of the settings screen: the five steps from an empty install to a message that arrives, in order, each with a tick once its saved value is there, the Whats360 account page and the Google AI Studio keys page as links, and the card closing itself when all five are done (`fields/wizard.php`, `src/Service/Steps.php`). It needs no state of its own: the saved settings are the state. The same card is drawn again on the Guide tab, and the two links are in that tab's link list.

### Fixed
- The single message on the Plugin tab was sent for all six events when the per-event boxes were empty, so one order produced five messages with the same text. It is the message for `order_created` only now, and every other event reads its own text.
- Two events on one order that would send exactly the same words send once: the second is written to the log as `PLG_SYSTEM_WHATS360_SKIP_SAME_TEXT` instead of being sent.
- The AI button wrote its draft into `jform[params][template]` only, whatever event was selected. It writes into the box for the selected event and language, refuses with a clear message when there is no such box, says where the text went, and the undo link puts back every box it changed.
- The AI draft rewrites the text already in that box instead of ignoring it, and keeps its placeholders.
- `onWhats360OrderAlert` accepts the event object the Joomla dispatcher hands a listener as well as the plain array, and the HikaShop bridge dispatches through `getDispatcher()->dispatch()` instead of the deprecated `triggerEvent()`.
- The log table is created with the syntax of the database the site runs on, and a failure there is reported instead of stopping the installation.
- The test button no longer posts seven fields the server ignores, its messages are translated, and it says that it uses the saved settings only.
- A number that still starts with a zero after the international prefix is refused with `SKIP_BAD_NUMBER` instead of being sent to an address nobody owns.
- The HTTP answer, the Gemini answer and the last-attempt panel no longer put a raw exception or an English sentence in front of the owner.
- The last-attempt panel, the test button and the AI panel draw the same message block.
- `enablePlugin()` in the package script only touches the `system` and `hikashop` copies of the plugin, and the plugin's installer script no longer drops the log table a third time.

### Fixed (the second pass)
- The headline of a failed send is our own translated sentence now, chosen from the HTTP code (`src/Service/Api.php`, `codeMessage()`); the service's own words stay in the response column of the log and under the answer panel.
- A Gemini failure no longer puts the provider's English text in the headline; it goes to the Joomla log.
- The log screen no longer shows a raw database exception: the reason goes to the Joomla log and the screen gets one translated sentence (`LogsModel::reportError()`).
- The log table is created with `DEFAULT ''` instead of `DEFAULT ""`, which failed on a database running with `ANSI_QUOTES`.
- The plugin's uninstall SQL ships for PostgreSQL as well, so removing only the plugin leaves no table behind there either.
- The install and uninstall messages are translated instead of English (`script.php`).

### Changed
- The package manifest and both plugin manifests are 1.5.18, with a full `creationDate`, and `updates.xml` announces 1.5.18.
- Five files are new in this version: `src/Service/Notice.php`, `src/Service/Steps.php`, `src/Service/Retry.php`, `fields/check.php` and `fields/wizard.php`, plus `sql/uninstall.pgsql.utf8.sql`.
- The new language strings are in en-GB, ar-EG and ar-AA.

## [1.5.17] - December 8, 2026

### Fixed
- The test button on the settings screen uses only the saved settings. It reads the mode, the address, the token, the HookURL secret, the device and the recipients from the saved parameters and ignores anything the request sends. Before, the request could carry its own address, so whoever may edit the plugin could have a saved secret sent to a host of their choosing without ever reading it on screen. The `core.manage` check on `com_plugins` and the CSRF token check are unchanged.
- A saved address that is not `https` is refused in the send path itself, in both modes, before anything is dialled: the API request and the HookURL send both return `PLG_SYSTEM_WHATS360_ERR_HTTPS`, and the log gets that translated line. Neither the token nor the HookURL secret leaves the site.
- A send stopped by the duplicate guard because another request was sending the same message at that moment writes its own reason, `PLG_SYSTEM_WHATS360_SKIP_IN_PROGRESS`, instead of the generic skip line.
- The template list field reads `template_languages` only when the form is present, so it no longer raises on a page that has no form.
- The guide tab no longer passes a fifth argument to `JLoader::registerNamespace`.

### Fixed (the second pass)
- The headline of a failed send is our own translated sentence now, chosen from the HTTP code (`src/Service/Api.php`, `codeMessage()`); the service's own words stay in the response column of the log and under the answer panel.
- A Gemini failure no longer puts the provider's English text in the headline; it goes to the Joomla log.
- The log screen no longer shows a raw database exception: the reason goes to the Joomla log and the screen gets one translated sentence (`LogsModel::reportError()`).
- The log table is created with `DEFAULT ''` instead of `DEFAULT ""`, which failed on a database running with `ANSI_QUOTES`.
- The plugin's uninstall SQL ships for PostgreSQL as well, so removing only the plugin leaves no table behind there either.
- The install and uninstall messages are translated instead of English (`script.php`).

### Changed
- The package manifest and both plugin manifests are 1.5.17, and `updates.xml` announces 1.5.17 with 1.5.17 download addresses.

### Unchanged
- The review findings held back from this version are untouched. `com_notivane` stays at 1.1.2. The templates, the log columns, the screens and the settings are as in 1.5.16.

### Package
- File `pkg_whats360_order_alerts-1.5.17.zip`, 130,497 bytes, MD5 `ba1bf35c6c18e3dd30a73c1da4780258`, SHA-256 `45d89aa3f902370ab402689d41cb727c0974337c73aabd26f596a9d9ee7658a2`.
- Eight files: the package manifest, `script.php`, `license.txt`, `updates.xml`, the package language file, then `plg_system_whats360` 1.5.17, `plg_hikashop_whats360` 1.5.17 and `com_notivane` 1.1.2.
- Against 1.5.16 (`2967f883ac91feb2520a28dafeeb91ef5b7651e68baeda0afa4a2ca5d6475e6e`) the only differences are 15 files: the package manifest, `updates.xml`, the two plugin manifests, three service and extension files, two field files and six language files.

### Tested on this build
- All 32 PHP files pass `php -l` and `token_get_all` with `TOKEN_PARSE` on PHP 8.3 and PHP 8.4.
- The changed send-path behaviour was exercised outside Joomla: a saved address that is not `https` is refused in both modes with no token or secret in the answer, and the settings test button ignores an address, token, secret, device and recipients supplied with the request.
- Not tested: install and uninstall on a site, and a live send. Both belong to the checks that follow this build.

## [1.5.15] - December 8, 2026

### Fixed
- The HTTP answer from the service and from Gemini is read with `getStatusCode()` and `getBody()`. The three services (`Ai.php`, `Api.php`, `Sender.php`) read `$response->code` and `$response->body` before, properties the Joomla 5 and 6 response object does not carry.
- The package language file sits where the package manifest declares it: `language/en-GB.pkg_whats360_order_alerts.sys.ini`. In 1.5.14 the file was nested one folder deeper, at `language/en-GB/en-GB.pkg_whats360_order_alerts.sys.ini`, so the declared path did not exist.

### Unchanged
- The send path, the event switches, the log columns, the templates, the screens and every setting.

### Package
- File `pkg_whats360_order_alerts-1.5.15.zip`, 129,350 bytes, MD5 `1bd9f016e08aed7bbe3823d1ff875ba7`, SHA-256 `9139def2c44361b985a6b1cf4049e63c1e15e810c6dd2ff746099c3a0ce2687d`.
- Eight files: the package manifest, `script.php`, `license.txt`, `updates.xml`, the package language file, then `plg_system_whats360` 1.5.15, `plg_hikashop_whats360` 1.5.15 and `com_notivane` 1.1.2.
- Against 1.5.14 (`9301d91584c6f9fd8c2f14d697c1e0b3f730e538e7a5c1fc44a87585b884b6ac`) the only differences are the four response reads, the language file's path, and the version strings.

### Tested on this build

Tested on the package with SHA-256 `9139def2c44361b985a6b1cf4049e63c1e15e810c6dd2ff746099c3a0ce2687d` (129,350 bytes), on real storefront orders:

- Joomla 6.2.2 with HikaShop 6.8.3: 1.5.14 was uninstalled and 1.5.15 installed fresh. Four extension records, both plugins enabled, log table created.
- A real order and a status change each reached the endpoint and were answered HTTP 200.
- The duplicate guard refused a repeat per order, per event and per number.
- The six lifecycle events fired in order on one order. A switched-off event wrote no row, two recipients got two rows, and an unknown status wrote nothing.
- The hook secret is masked in the log and the clear control works. A 302 is not followed, a guest is refused, a Manager is refused with 403, and a request without the CSRF token is refused.
- All five placeholders resolved, and an Arabic order took the Arabic template.
- An order created in the back office fired `order_created`.
- JED Checker 3.3.0 reported no errors and no warnings, with one informational notice.
- Joomla 5.4.7 and Joomla 6.1.2: install and uninstall clean on both, including the upgrade in place from 1.5.11 to 1.5.15.
- Not verified: a live send to a real WhatsApp device. No device is linked yet.

## [1.5.14] - December 8, 2026

### Fixed
- The customer name reaches the message on HikaShop. The bridge takes it from the order's billing address - `$order->cart->billing_address` on a fresh order, the address row the order points at when a status change carries little more than the order id - in HikaShop's own first, middle, last order. The four earlier candidates stay as fallbacks, and an order with no address at all still sends a message that reads correctly, without a name.
- The stray `updates.xml` inside the system plugin is gone. The package manifest never declared it, so it never installed; it only sat in the zip announcing a 1.2.6 update address under whats360.live that nothing pointed at. A file the manifest does not declare is one of the things the Joomla Extensions Directory checker flags.

### Security
- Every secret the plugin holds is removed from the answer a send writes to the log: the API token, the HookURL secret and the Gemini key, each as it was sent and URL-encoded, in both the HookURL and the direct API modes. Before, only the token was removed, so an endpoint that echoed its request headers wrote the `X-Hook-Secret` value into the log in plain text.
- Each saved secret has a tick box beside it on the settings screen that saves an empty value, so a stored secret can be cleared without touching the database. An empty box still means "keep the saved value".

### Changed
- The package manifest no longer carries a `<php_minimum>` element. The package format does not define one, so the checker reported it as unknown; the sub-extension manifests are unchanged.
- Every PHP file in the package now opens with the full GPL notice: copyright line, `@license` line, the terms of the licence in full, and `SPDX-License-Identifier: GPL-2.0-or-later`. All 32 files carry it, the component's seven included.
- The package ships its own en-GB language file, `language/en-GB/en-GB.pkg_whats360_order_alerts.sys.ini`, declared in the package manifest.
- Deprecated Joomla calls are replaced with the forms Joomla 6 keeps: `Factory::getConfig()` and `Factory::getLanguage()` are read from the application object, and `Joomla\CMS\Http\HttpFactory::getHttp()` became `Joomla\Http\HttpFactory::getHttp()` on a factory instance. Redirect following is still off on every outgoing request, because each call still passes `['follow_location' => 0]`.
- The character list `trim()` uses on an AI answer is written without the hexadecimal and octal escapes the checker reads as obfuscation. The same characters are trimmed.

### Unchanged
- The send path, the event switches, the log columns, the templates and the screens.

### Package
- File `pkg_whats360_order_alerts-1.5.14.zip`, 129,344 bytes, MD5 `11004317fab78de00119c86739a4151d`, SHA-256 `9301d91584c6f9fd8c2f14d697c1e0b3f730e538e7a5c1fc44a87585b884b6ac`.
- Eight entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, the package language file, then `plg_system_whats360` 1.5.14, `plg_hikashop_whats360` 1.5.14 and `com_notivane` 1.1.2.
- `com_notivane` keeps its name and its 1.1.2 version; its zip was rebuilt only because its seven PHP files carry the notice.
- Against 1.5.13 (`f86695bd4330a7e06aa21211dbba9ca54c831b9fc6551dee622d1aaeb4623eed`) the only differences are the removed file, the added language file, the GPL notice in every PHP file, the deprecation and trim changes, and the version strings.

### Tested on this build
- Not tested on a site at the time of publishing. What was checked on the file itself: the manifest is the first entry, the archive hashes to the values above, its manifest declares element `pkg_whats360_order_alerts` and version 1.5.14, and the update file it ships announces 1.5.14.

## [1.5.13] - December 8, 2026

### Fixed
- The customer name now reaches the message on HikaShop. The bridge read the name from `$order->customer->name`, `$order->order_user->name`, `order_user_name` and `customer_name`, and all four are empty at the moment the order events fire, so the default template sent "Hi, thank you for your order B3R8..." with no name in it. The name is now taken from the order's billing address - `$order->cart->billing_address` on a fresh order, the address row the order points at when a status change hands over little more than the order id - in HikaShop's own first, middle, last order. The four earlier candidates stay as fallbacks, and an order with no address at all still sends a message that reads correctly, without a name.

### Security
- Every secret the plugin holds is now removed from the answer a send writes to the log. Before, only the API token was removed, so a HookURL endpoint that echoes its request headers - an ordinary thing to build - would write the `X-Hook-Secret` value into the log's answer column in plain text, where a Super User can read it and where it stays. The token, the HookURL secret and the Gemini key are all removed now, each as it was sent and URL-encoded, in both the HookURL and the direct API modes.
- Each saved secret can be removed from the settings screen. A tick box beside the API token, the HookURL secret and the Gemini key saves an empty value when it is ticked, so a secret that was saved once no longer needs a database edit to remove. An empty box still means "keep the saved value", as before.

### Package
- File `pkg_whats360_order_alerts-1.5.13.zip`, 119,239 bytes, MD5 `86a8fceb61e8c340d54c2db6b2ebe8de`, SHA-256 `f86695bd4330a7e06aa21211dbba9ca54c831b9fc6551dee622d1aaeb4623eed`.
- Seven entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, then `plg_system_whats360` 1.5.13, `plg_hikashop_whats360` 1.5.13 and `com_notivane` 1.1.2.
- The only differences from 1.5.12 are `src/Service/Api.php`, `src/Service/Sender.php`, `src/Extension/Whats360.php`, `fields/secret.php`, `fields/aikey.php` and the three language files in the system plugin, `src/Extension/Whats360.php` in the HikaShop bridge, and the version strings.

### Tested on this build
- Not tested on a site at the time of publishing. What was checked on the file itself: the manifest is the first entry, the archive hashes to the values above, its manifest declares element `pkg_whats360_order_alerts`, version 1.5.13 and PHP 8.1, and the update file it ships announces 1.5.13.

## [1.5.12] - December 8, 2026

### Fixed
- The duplicate guard also counts an attempt the service answered with a 2xx that carried no status the plugin could read. That message may have gone out, so a repeat of the same order, event and recipient is refused. Before, only a row with status `sent` blocked a repeat, and an unconfirmed attempt left the next one free, so the same message could go to the customer twice.
- A definite refusal still leaves the next attempt free: no answer, a timeout, a 4xx or a 5xx means nothing was sent.

### Package
- File `pkg_whats360_order_alerts-1.5.12.zip`, 117,144 bytes, MD5 `cd70533fae443807fc379b75d4fe3a2e`, SHA-256 `a950f9db3b96be8e31419ca14b784fd5d2069661d745ede1aaf8d3ef8ec14db1`.
- Seven entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, then `plg_system_whats360` 1.5.12, `plg_hikashop_whats360` 1.5.12 and `com_notivane` 1.1.2.
- The only differences from 1.5.11 are `alreadyLogged()` in `plg_system_whats360/src/Extension/Whats360.php` and the version strings.

### Tested on this build
- No test rows for 1.5.12 at the time of publishing. What was checked on the file itself: the manifest is the first entry, the archive hashes to the values above, its manifest declares element `pkg_whats360_order_alerts`, version 1.5.12 and PHP 8.1, and the update file it ships announces 1.5.12.

## [1.5.11] - December 7, 2026

### Fixed
- The package installer script class name matches the package element (`Pkg_Whats360_order_alertsInstallerScript`), and the system plugin's installer script class name now matches its element (`PlgSystemWhats360InstallerScript`). Before, both classes still carried the old names, so Joomla did not run them and the log table was not created on a fresh install.
- The package archive now lists `pkg_whats360_order_alerts.xml` first. The 1.5.10 archive began with a `packages/` directory entry, and Joomla answered "Unable to detect manifest file" on install.

### Removed
- `admin/src/Model/ReportsModel.php` and the empty folders `admin/src/View/Reports` and `admin/tmpl/reports` are out of the `com_notivane` bundle again. 1.5.10 had restored them by mistake.

### Package
- File `pkg_whats360_order_alerts-1.5.11.zip`, 116,888 bytes, MD5 `eb6e5a55fca4f2dbcc9f9e39b574be1c`, SHA-256 `59f503f0355e54c7d0ead61f7f2fccc2849697e13fecaec1144e6cb37dfcf139`.
- Seven entries: the package manifest, `script.php`, `license.txt`, `updates.xml`, then `plg_system_whats360` 1.5.11, `plg_hikashop_whats360` 1.5.11 and `com_notivane` 1.1.2.
- The only differences from 1.5.9 are the two installer script class names, the version strings and those two empty folders.

### Tested on this build
- The test matrix records no rows for 1.5.11. What was checked on the file itself: the manifest is the first entry, the archive hashes to the value above, its manifest declares element `pkg_whats360_order_alerts`, version 1.5.11 and PHP 8.1, and the update file it ships announces 1.5.11. The install and send results recorded in this file belong to 1.5.9.

## [1.5.10] - December 7, 2026

### Withdrawn
- 1.5.10 did not install. Its archive began with a `packages/` directory entry instead of the package manifest, and Joomla answered "Unable to detect manifest file". It also carried `admin/src/Model/ReportsModel.php`, which 1.5.9 did not have and which no screen calls. 1.5.11 replaces it.
- It did fix the package installer script class name, and 1.5.11 keeps that fix.

### Package
- File `pkg_whats360_order_alerts-1.5.10.zip`, 121,398 bytes, MD5 `c3d9f642ee8be41609de24d2b68d201f`, SHA-256 `c1ebfa5f5d5d53cf4cd0b0520f5f6bf377c198d2245df67da7c5e4084d4537cd`.

## [1.5.9] - December 7, 2026

### Changed
- The product and the package are renamed Whats360 Order Alerts. The package element is `pkg_whats360_order_alerts` and the package file is `pkg_whats360_order_alerts-1.5.9.zip`.
- The settings screen is now a system plugin, `plg_system_whats360`. The HikaShop listener is a separate bridge, `plg_hikashop_whats360`, which hands order events to the system plugin.

### What this build contains
- A settings screen with five tabs: Plugin, Templates, AI drafts, Terms, Guide.
- Templates: one message per event and per language, falling back to the Plugin tab message.
- AI drafts with the Google Gemini key, model, language, tone and longest message.
- A Terms tab with the terms of use.
- Admin language files in en-GB, ar-EG and ar-AA.
- The Message log screen, from `com_notivane` 1.1.2.

### Package
- File `pkg_whats360_order_alerts-1.5.9.zip`, 118,514 bytes, MD5 `892eecff293e9c6f3c582d72c453de68`, SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`.
- Installs `plg_system_whats360` 1.5.9, `plg_hikashop_whats360` 1.5.9 and `com_notivane` 1.1.2.

### Tested on this build

From the test matrix for 1.5.9 (SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`):

- Clean install of the 1.5.9 package on the Joomla 5 test site: the installer showed "Installation of the package was successful", and the installed plugin manifest reads back 1.5.9.
- Real send on 1.5.9: HikaShop order 29, status change created to confirmed, log row 21, sent, HTTP 200, WhatsApp message id `3EB0E740D2E32A0B6B8EDF`.
- Duplicate lock on 1.5.9: two identical events fired in parallel on order 41, row 22 sent and row 23 skipped as a duplicate.
- Multi-language on 1.5.9: order 31 with an ar-AA template, row 25, template column `order_created/ar-AA`, message id `3EB003172935392F1BC139`.
- Unknown event with every switch off on 1.5.9: `my_store_order_paid` from an external caller produced no row and no message.
- Open redirect on 1.5.9: a HookURL that answers 301 is refused rather than followed, answered as "Whats360 refused the request (HTTP 301)".
- Settings test button on 1.5.9 with the token box empty: one message, message id `3EB07879EFFF1446199A99`.

The five lifecycle transitions (confirmed, shipped, delivered, cancelled, refunded) were proven on 1.5.7, not on 1.5.9; the matrix records no change to the code they cover between that build and 1.5.9.

## [1.2.7] - December 7, 2026

### Added
- AI drafts tab: AI drafts on/off, the Google Gemini API key, the model, the default language, the default tone and the longest message.
- **Write a draft** button under the Message field on the Plugin tab, with a tone, a language and an optional hint. The draft goes into the field for editing; nothing is saved and nothing is sent by the button.
- The guide is restructured into Overview, Installation, Connection, Recipients, Templates, AI, Events, Send, Log and Support, with a payment methods block.

### Changed
- The Guide tab is rendered from the plugin's own guide field, so its wording ships with the plugin.
- Tones offered by the AI writer: friendly, formal, casual, apologetic, enthusiastic.

### Notes
- Built and installed on a Joomla 6.2.2 test site on December 7, 2026. Not submitted to the Joomla Extensions Directory.
- Package file: `pkg_notivane-1.2.7.zip`, 84,824 bytes, MD5 `429736a2b1da24defbc9637cea709c08`. Inner plugin package `packages/plg_hikashop_notivane-1.2.7.zip`, MD5 `47fe7ef555331c0e72ce770af74c9ba0`.

## [1.2.6] - in test, date not recorded

### Added
- The Guide tab: the steps from a fresh install to a message arriving, inside the plugin settings.

### Notes
- An in-test build, superseded by 1.2.7 before submission. Its guide text was replaced by the 1.2.7 structure.

## [1.2.4] - December 7, 2026

### Fixed
- The component manifest now carries the `<element>` tag, so Joomla installs the component as `com_notivane`, the name the code boots, instead of `com_notivaneorderalerts`. In 1.2.3 the wrong element name made the log screen answer HTTP 500.

### Changed
- The component is raised to 1.0.3 as part of the same fix.

### Notes
- Uploaded to the Joomla Extensions Directory on December 7, 2026 and pending screening.
- Package file: `pkg_notivane-1.2.4.zip`, 65,954 bytes, MD5 `aa9615f25585f912046a379bf5c0da8a`.
- Checked with JED Checker 3.3.0 on the uploaded package: 14 rules, zero errors and zero warnings. The notes it raised were the `en-GB` `sys.ini` file name derived from the package name, the `<php_minimum>` element it does not recognise, and three deprecation notices for `Factory::getConfig()` logged for a future release.
- Clean install on Joomla 6.2.2 from the same package: the **Notivane Order Alerts** entry appears under Components, the Manage screen shows plugin 1.2.4, component 1.0.3 and package 1.2.4, and the settings screen and the log screen both open.
- A real send from the same build: a HikaShop order raised `order_created`, the log row shows sent, the service answered HTTP 200, and the message reached the business number only.

## [1.2.3] - date not recorded

### Notes
- Shipped a component manifest without `<element>`, so Joomla installed the component under the wrong name and the log screen answered HTTP 500. Replaced by 1.2.4.

[1.5.18]: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.18
[1.2.7]: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.2.7
[1.2.4]: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.2.4
