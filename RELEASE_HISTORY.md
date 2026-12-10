# Release history

The release record for Whats360 Order Alerts for Joomla. The published package files carry the earlier name: `pkg_notivane-<version>.zip`. Newest first. This record is never rewritten: a new version is added at the top, and an older entry is corrected only when a fact in it was wrong, with the correction stated.

From this point on, this file together with [CHANGELOG.md](CHANGELOG.md) and the GitHub Releases is the official release record for the package. The Joomla Extensions Directory listing and the publishing record are sources, not the record of last resort.

| Version | Release date | Update type | Status | Release files |
|---|---|---|---|---|
| 1.5.23 (rebuild) | December 10, 2026 | The package rebuilt without `src/updates.xml`, a file the manifest never declared, and republished in place; nothing else changed | Current: GitHub Release v1.5.23 and GitHub Pages both serve this build | GitHub Release v1.5.23 |
| 1.5.23 | December 9, 2026 | Patch: the retry's "already sent" check no longer throws, and a check it cannot read leaves the row untouched instead of closing it | Published as GitHub Release v1.5.23 | GitHub Release v1.5.23 |
| 1.5.22 | December 9, 2026 | Patch: the scheduled retry task runs - one parameter type in `onExecuteTask()` | Published as GitHub Release v1.5.22, pre-release | GitHub Release v1.5.22 |
| 1.5.21 | December 9, 2026 | Patch: the automatic retry task is created on a fresh install as well as on an update, the send path refuses a saved address that is not a public host, a retry keeps the customer name, a duplicate check that cannot read the log is logged, and "retry all" reports every row | Published as GitHub Release v1.5.21, pre-release | GitHub Release v1.5.21 |
| 1.5.20 | December 9, 2026 | Patch: the HikaShop bridge reads the order number, the total and the currency from `#__hikashop_order` for all six events, the internal order id is no longer used as an order number, and a total that cannot be read stays out of the message instead of becoming 0.00 | Published as GitHub Release v1.5.20, pre-release | GitHub Release v1.5.20 |
| 1.5.19 | December 9, 2026 | Patch: the four changes the published 1.5.18 package was missing - the log screen's retry buttons, the translated database error, the translated failure headline and the Guide-tab first-run card - with `com_notivane` 1.1.3 and a build that packs every file and checks each archive against its tree | Published as GitHub Release v1.5.19, pre-release | GitHub Release v1.5.19 |
| 1.5.18 | December 9, 2026 | Patch: a complete default message for each of the six events, the single message is no longer sent for every event, the AI drafts into the box of the chosen event and language and can draft every template, check lines under the settings that must be right, and the medium and light fixes from the 1.5.17 review | Published as GitHub Release v1.5.18, pre-release | GitHub Release v1.5.18 |
| 1.5.17 | December 8, 2026 | Patch: the settings test button uses the saved settings only, a saved address that is not https is refused in the send path, the duplicate-guard skip has its own log reason, and two smaller fixes | Published as GitHub Release v1.5.17, pre-release | GitHub Release v1.5.17 |
| 1.5.15 | December 8, 2026 | Patch: the HTTP answer is read with getStatusCode() and getBody(), and the package language file sits at the path its manifest declares | Published as GitHub Release v1.5.15 | GitHub Release v1.5.15 |
| 1.5.14 | December 8, 2026 | Patch: the JED review fixes - the stray updates.xml out, an unsupported php_minimum out, the GPL notice in all 32 PHP files, a package language file, the deprecated Joomla calls moved to their Joomla 6 forms - on top of 1.5.13's secret and customer-name fixes | Published as GitHub Release v1.5.14 | GitHub Release v1.5.14 |
| 1.5.13 | December 8, 2026 | Patch: the customer name is read from the HikaShop order's billing address, every secret is removed from the log's answer, and each saved secret can be cleared from the settings screen | Published as GitHub Release v1.5.13 | GitHub Release v1.5.13 |
| 1.5.12 | December 8, 2026 | Patch: the duplicate guard also counts an unconfirmed 2xx attempt | Published as GitHub Release v1.5.12 | GitHub Release v1.5.12 |
| 1.5.11 | December 7, 2026 | Patch: installer script class names for the package and the system plugin, manifest first in the archive, the reports file and two empty folders removed again | Published as GitHub Release v1.5.11 | GitHub Release v1.5.11 |
| 1.5.10 | December 7, 2026 | Patch: package installer script class name | Withdrawn, does not install: the archive began with a directory entry, so Joomla could not detect the manifest | GitHub Release v1.5.10 |
| 1.5.9 | December 7, 2026 | Package renamed Whats360 Order Alerts; system plugin plus HikaShop bridge; Terms tab; three admin languages | Superseded by 1.5.10, then 1.5.11 | GitHub Release v1.5.9 |
| 1.2.7 | December 7, 2026 | Minor: AI drafts tab, Write a draft button, restructured guide | Built and installed on the test site, not submitted | GitHub Release v1.2.7 |
| 1.2.6 | In test, date not recorded | Minor: added the Guide tab | Superseded by 1.2.7 before submission | Not archived |
| 1.2.4 | December 7, 2026 | Patch: component manifest element, component 1.0.3 | Uploaded to the Joomla Extensions Directory, pending screening | GitHub Release v1.2.4 |
| 1.2.3 | Date not recorded | Patch | Replaced by 1.2.4 | Not archived |

## 1.5.23 rebuild - December 10, 2026

- Version number: 1.5.23, unchanged. The build was rebuilt and republished in place; no new version was cut.
- Package file: `pkg_whats360_order_alerts-1.5.23.zip`, 162,824 bytes, MD5 `cd40442b84e6059c527ed35f44b17933`, SHA-256 `b12b97bf8e2e7aaf6fa13d3b2de393a996e795959962d925ba6439106c2f8c63`.
- Why: the December 9 build carried `src/updates.xml`, a file the package manifest never declared, and an undeclared file is one of the things the Joomla Extensions Directory checker flags. The rebuild drops it; nothing else changed.
- Served by: GitHub Release v1.5.23 (https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.23/pkg_whats360_order_alerts-1.5.23.zip) and GitHub Pages (https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip), both 162,824 bytes with the SHA-256 above. The unversioned Pages file `pkg_whats360_order_alerts.zip` serves the same bytes.
- The December 9 entry below keeps the numbers of the file that was published on that day.

## 1.5.23 - December 9, 2026

- Version number: 1.5.23.
- Update type: patch. No SQL change, no table change, no column change, no settings change, no template change and no screen change. The change is in the retry check of `plg_system_whats360`.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.23.zip`, 163,436 bytes, MD5 `afe22ccb5c4eec7d818935fa3d173f3e`, SHA-256 `d87e5255eea55d7d1b39623a81e6f1dca93e51ec0419fd16b847c3c743ee4b5d`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.23.
- Contents: `plg_system_whats360` 1.5.23, `plg_hikashop_whats360` 1.5.23, `com_notivane` 1.1.3 (byte-identical to the one in 1.5.22), plus the package's own en-GB language file.
- Changes: `Retry::alreadySent()` in `src/Service/Retry.php` passed cast expressions to `Joomla\Database\DatabaseQuery::bind()`, whose value parameter is by reference; PHP 8 refuses an expression there, the call threw, the `catch (\Throwable)` returned `true`, and every retry was closed as already sent without an attempt. The four values go into local variables first. The method returns `bool|null` now: `null`, a check that could not be read, leaves the row untouched - no status, no attempts, no next try - and writes the reason to the Joomla log instead of closing the row. The scheduled task, "Send again" and "Send every failed message again" all go through that one check.
- Why it exists: the automatic retry had never sent a message. The scheduled task did not run before 1.5.22, and with the task running the check that decides whether a row was already sent threw on every call and was read as "already sent".
- Tested: the six acceptance checks passed on this package's SHA-256 - the security check 13/13, the 26 check-list scenarios, the code review (10 findings, 9 closed, one open and recorded as a known limit), a real order placed from the storefront with its log row and a refused repeat, clean install with uninstall, reinstall and upgrade on Joomla 6.2.2 with HikaShop 6.8.3, and a message that arrived in the Whats360 inbox with the provider id in the log matching it. The GitHub release asset and the GitHub Pages copy both download as 163,436 bytes with the SHA-256 above, and the ZIP holds eight entries with the package manifest first. Not verified on this build: Joomla 5, HikaShop versions other than 6.8.3, and the AI model list.
- The update file the package ships announces 1.5.23 and points at https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip. The file served at https://whats360-api.github.io/notivane-order-alerts/updates.xml announced 1.5.15 at the time of the release; it was corrected afterwards and now serves 1.5.23, the same version and download address as the package copy.
- The unversioned address https://github.com/whats360-api/whats360-joomla-plugin/releases/latest/download/pkg_whats360_order_alerts.zip answers 404: `/releases/latest` resolves to v1.5.23, but that release carries the package only under its versioned name, so the address asks for a file name the release does not have. The versioned address above is the one that works.

## 1.5.22 - December 9, 2026

- Version number: 1.5.22.
- Update type: patch. One parameter type in `plg_system_whats360`, no logic, no data, no row migration.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.22.zip`, 162,136 bytes, MD5 `89e1ec431888c77b953793aafa2fc32c`, SHA-256 `6e82f3dc5d98b7122ba0c30b78c83ffc675debfc3b3f47770d2b536d8208748e`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.22, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.22, `plg_hikashop_whats360` 1.5.22, `com_notivane` 1.1.3, plus the package's own en-GB language file.
- Changes: `onExecuteTask()` in `src/Extension/Whats360.php` takes its parameter as `EventInterface $event`. Without the type hint Joomla registers the method as a legacy listener and unpacks the event arguments by position, so the method received the task object instead of the event, returned at its first guard and never reported a result: `com_scheduler` recorded exit code 1 (RUNNING) on every run since 1.5.18 and no retry pass executed. The routine name `plg_system_whats360.retry` is unchanged, so existing scheduler rows start working as they are.
- Why it exists: the automatic retry shipped in 1.5.18 never ran on a real site.
- Tested: no test row is recorded for this build. The six acceptance checks were run on 1.5.23, which is this build plus the retry check in the entry above.
- The update file served at https://whats360-api.github.io/notivane-order-alerts/updates.xml was not updated for 1.5.22 and still announces 1.5.15.

## 1.5.21 - December 9, 2026

- Version number: 1.5.21.
- Update type: patch. Same templates, screens, settings and log columns as 1.5.20, plus one new log column (`customer_name`) that is added to an existing table the same way `attempts` and `next_try` are.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.21.zip`, 162,133 bytes, MD5 `b12ab3b52c63230de5b4a6ae4951cd3d`, SHA-256 `a6ec5b635483212b7c473db5faf6b5885e937317ac032ba572147438c43095e6`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.21, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.21, `plg_hikashop_whats360` 1.5.21, `com_notivane` 1.1.3 (byte-identical to the one in 1.5.20), plus the package's own en-GB language file.
- Changes: the automatic retry task is added on install, on update and in postflight, with one guard so it is never added twice; the send path refuses a saved address that is not a public host, on the order path as the test button already did; a retry sends the customer name the row was written with, which the new `customer_name` column keeps; a duplicate check that cannot read the log table writes a warning to the Joomla log; "retry all" returns every row it tried and counts its result by the rows that went; the scheduler names the routine in all three languages; and three cleanups from the review (a dead assignment, a dead branch, a wrong docblock).
- Why it exists: the review of 1.5.20 found that a fresh install got no automatic retry at all, because `scheduleTask()` was called from `update()` only. It also found that the public-host check the test button applies was missing from the path that actually sends an order message, that a retried message carried an empty name field, and that two guards passed in silence when the log table could not be read.
- Corrected record: the 1.5.18 entry in CHANGELOG.md said the retry task "is created on install". It was created on update only; that sentence is corrected in place and the fix is in this build.
- Tested: all 37 PHP files lint clean on PHP 8.3 and 8.4, the four archives pass `unzip -t`, each nested archive is byte-identical to the tree it was built from, the `com_notivane` archive is byte-identical to the one shipped in 1.5.20, and the three release files download from GitHub with the sizes and the SHA-256 above. Not tested on this build: install, uninstall, a live send, the retry buttons and the scheduler task on a real site, which belong to the checks that follow it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml has not been updated for 1.5.21 and still serves an older listing.

## 1.5.20 - December 9, 2026

- Version number: 1.5.20.
- Update type: patch. Same templates, screens, settings, retry task, send path and log columns as 1.5.19. The changes are in the HikaShop bridge and in how the message values are filled.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.20.zip`, 164,547 bytes, MD5 `557f805e382f549f043e7292ad4b2b99`, SHA-256 `ad1f05ee9d0ec0d58aac15b523fe14a3cc1303bdeb296884e37f6233a75610ec`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.20, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.20, `plg_hikashop_whats360` 1.5.20, `com_notivane` 1.1.3, plus the package's own en-GB language file.
- Changes: the bridge reads `order_number`, `order_full_price` and `order_currency_id`, with `order_lang`, from `#__hikashop_order` by the order id for all six events, and the event object supplies the order id only; `{order_number}` is no longer filled with the internal order id; `{order_total}` is empty rather than `0.00` when no amount is available; the log's reason column names the placeholders that had no value (`PLG_SYSTEM_WHATS360_REASON_EMPTY`).
- Why it exists: two defects were seen in log lines from a real 1.5.19 site. The bridge built the message from the event object, and HikaShop hands a status change an object holding only the columns that save touched, so the order number and the total were missing or wrong for every event except `order_created`. The template engine then hid the missing number by putting the internal order id in its place, and hid the missing total as `0.00`. All six events now read one row from the order table.
- Tested: all 37 PHP files lint clean on PHP 8.3 and 8.4, the four archives pass `unzip -t`, each nested archive is byte-identical to the tree it was built from, and the three release files download from GitHub with the sizes and the SHA-256 above. Not tested on this build: install, uninstall, a live send and the retry buttons on a real site, which belong to the checks that follow it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml has not been updated for 1.5.20 and still serves an older listing.

## 1.5.19 - December 9, 2026

- Version number: 1.5.19.
- Update type: patch. Same templates, screens, settings, send path and log columns as 1.5.18. The only changes are the four that were written for 1.5.18 but were not inside its package, plus the build step that dropped them.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.19.zip`, 163,529 bytes, MD5 `c5ac6779cffcfa17cc672657513ae2ff`, SHA-256 `02605454f4ce1c3902e8f46344d5a69a741f2321513aa7eae29d98a8d0f4fd5b`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.19, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.19, `plg_hikashop_whats360` 1.5.19, `com_notivane` 1.1.3, plus the package's own en-GB language file.
- Changes: the log screen carries a retry button on every failed row and a retry-all button that shows how many rows it will send and asks before it sends them; the log screen's database error is one translated sentence with the database's own text in the Joomla log; a failed send's headline is the plugin's own translated sentence instead of the service's English text; the first-run card is drawn on the Guide tab as well, with the account page and Google AI Studio links. `com_notivane` moved from 1.1.2 to 1.1.3 for those two changes.
- Why it exists: the published 1.5.18 package was built by a script that copied the previous `com_notivane` archive instead of building the current source, and its list of plugin files did not include `src/Service/Api.php` or `fields/guide.php`. So four changes listed in the 1.5.18 entry below were not in the 1.5.18 package. The build used here packs every file of each tree and compares each archive with its tree after building.
- Tested: all 37 PHP files lint clean on PHP 8.3 and 8.4, the four archives pass `unzip -t`, each nested archive is byte-identical to the tree it was built from, and the three release files download from GitHub with the sizes and the SHA-256 above. Not tested on this build: install, uninstall, a live send and the retry buttons on a real site, which belong to the checks that follow it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml has not been updated for 1.5.19 and still serves an older listing.

## 1.5.18 - December 9, 2026

- Version number: 1.5.18.
- Update type: patch. The screens gain notes and check lines, the AI button gains a second button, and the message each event sends changes: the single message on the Plugin tab is no longer sent for every event. No change to the log columns, the recipients, the send path or the API.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.18.zip`, 163,319 bytes, MD5 `c75cf1c2d3520d9f7f0b032563ef8db6`, SHA-256 `5e60ee84bf406724b9d400761e10c173de6f78b24ba1718eb948051f2d032427`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.18, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.18, `plg_hikashop_whats360` 1.5.18, `com_notivane` 1.1.2, plus the package's own en-GB language file.
- Changes: every one of the six order events has its own complete default message in each of the three languages (18 texts, the same five placeholders, short WhatsApp wording), and the single message on the Plugin tab is read for `order_created` only; two events on one order that would say exactly the same words send once; the AI button writes into the box of the selected event and language and a new button drafts every template box in its own language, with undo for every box it changed; the AI draft rewrites the text already in the box and keeps its placeholders; the HikaShop bridge dispatches through the Joomla dispatcher; the log table is created in the syntax of the site's own database and a failure there is reported instead of stopping the install; the test button no longer posts fields the server ignores; a local number that starts with a zero is refused; no raw exception reaches the owner on any screen; check lines under the token, device, HookURL, Gemini key and model; notes at the top of the event switches and the Templates tab; a first-run card on top of the settings screen with the five setup steps, a tick per step from the saved settings, the account and Google AI Studio links, closing itself when the five are done and drawn again on the Guide tab; a retry button on every failed row in the log screen and a second button that repeats every failed row after showing the count and asking; the automatic retry as a task in Joomla's own scheduler (transport and server failures only, three attempts, rows from the last 24 hours, skipped when the switch is off); and the two columns the retry needs (`attempts`, `next_try`) added to the log table on upgrade without losing a row.
- Against 1.5.17 the differences are those changes, five new files (`src/Service/Notice.php`, `src/Service/Steps.php`, `src/Service/Retry.php`, `fields/check.php`, `fields/wizard.php`), a PostgreSQL uninstall script, and the version strings.
- Tested: all 36 PHP files parse with `token_get_all` `TOKEN_PARSE` and lint clean on PHP 8.3 and 8.4, the four archives pass `unzip -t`, and every language key the code asks for exists in en-GB, ar-EG and ar-AA. Not tested on this build: install, uninstall, a live send and each template box on a real site, which belong to the checks that follow it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml has not been updated for 1.5.18 and still serves an older listing.

- Correction (December 9, 2026): the published 1.5.18 package did not contain the retry buttons on the log screen, the translated database error, the translated failure headline or the Guide-tab first-run card. The build script copied the previous component archive and left two plugin files out of the pack. Those four changes are in 1.5.19; this entry keeps its original text and this note says what was wrong with it.

## 1.5.17 - December 8, 2026

- Version number: 1.5.17.
- Update type: patch. No change to the templates, the log columns, the screens or any setting.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.17.zip`, 130,497 bytes, MD5 `ba1bf35c6c18e3dd30a73c1da4780258`, SHA-256 `45d89aa3f902370ab402689d41cb727c0974337c73aabd26f596a9d9ee7658a2`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.17, published as a pre-release.
- Contents: `plg_system_whats360` 1.5.17, `plg_hikashop_whats360` 1.5.17, `com_notivane` 1.1.2, plus the package's own en-GB language file.
- Changes: the settings test button now takes the mode, address, token, secret, device and recipients from the saved settings and ignores the request; a saved address that is not `https` is refused in the send path in both modes, with `PLG_SYSTEM_WHATS360_ERR_HTTPS` written to the log; a send stopped by the duplicate guard writes `PLG_SYSTEM_WHATS360_SKIP_IN_PROGRESS`; the template list field reads its saved value only when the form is present; the guide tab passes four arguments to `JLoader::registerNamespace`. The two new language strings are in en-GB, ar-EG and ar-AA.
- Against 1.5.16 the only differences are those changes and the version strings, in 15 files.
- Tested: all 32 PHP files parse with `token_get_all` `TOKEN_PARSE` and lint clean on PHP 8.3 and 8.4, and the changed send-path behaviour was exercised outside Joomla. Not tested on this build: install, uninstall and a live send, which belong to the checks that follow it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml has not been updated for 1.5.17 and still serves an older listing.

## 1.5.15 - December 8, 2026

- Version number: 1.5.15.
- Update type: patch. No change to the send path, the event switches, the templates, the log columns, the screens or any setting.
- Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.15.zip`, 129,350 bytes, MD5 `1bd9f016e08aed7bbe3823d1ff875ba7`, SHA-256 `9139def2c44361b985a6b1cf4049e63c1e15e810c6dd2ff746099c3a0ce2687d`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.15
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.15/pkg_whats360_order_alerts-1.5.15.zip
- Contents: `plg_system_whats360` 1.5.15, `plg_hikashop_whats360` 1.5.15, `com_notivane` 1.1.2, plus the package's own en-GB language file.
- Changes: the HTTP answer from the service and from Gemini is read with `getStatusCode()` and `getBody()` in the AI, API and sender services, instead of the `code` and `body` properties the Joomla 5 and 6 response object does not carry. The package language file now sits at `language/en-GB.pkg_whats360_order_alerts.sys.ini`, the path the manifest declares; in 1.5.14 it was nested one folder deeper.
- Against 1.5.14 the only differences are those four response reads, the language file's path and the version strings.
- Tested on Joomla 6.2.2 with HikaShop 6.8.3 on real storefront orders: fresh install after uninstalling 1.5.14, real order and status change answered HTTP 200, duplicate guard, the six lifecycle events, switched-off and unknown events writing nothing, two recipients getting two rows, hook secret masked with the clear control working, 302 not followed, guest, Manager and CSRF refused, all five placeholders, an Arabic order taking the Arabic template, a back-office order firing `order_created`, and JED Checker clean apart from one informational notice. Install and uninstall clean on Joomla 5.4.7 and 6.1.2, including the upgrade in place from 1.5.11. Not verified: a live send to a real WhatsApp device, because no device is linked yet.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.15.

## 1.5.14 - December 8, 2026

- Version number: 1.5.14.
- Update type: patch. No change to the send path, the event switches, the templates, the log columns or the screens.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.14.zip`, 129,344 bytes, MD5 `11004317fab78de00119c86739a4151d`, SHA-256 `9301d91584c6f9fd8c2f14d697c1e0b3f730e538e7a5c1fc44a87585b884b6ac`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.14
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.14/pkg_whats360_order_alerts-1.5.14.zip
- Contents: `plg_system_whats360` 1.5.14, `plg_hikashop_whats360` 1.5.14, `com_notivane` 1.1.2, plus the package's own en-GB language file.
- Changes: the Joomla Extensions Directory checker's findings on the 1.5.12 package are fixed. The stray `updates.xml` that shipped inside the system plugin is gone - the manifest never declared it, so it never installed, and it announced a 1.2.6 address nothing pointed at. The package manifest no longer carries the `<php_minimum>` element the package format does not define. Every PHP file in the package, all 32, opens with the full GPL notice and an SPDX identifier. The package ships its own en-GB language file, declared in the manifest. The deprecated `Factory::getConfig()`, `Factory::getLanguage()` and `Joomla\CMS\Http\HttpFactory::getHttp()` calls are replaced with their Joomla 6 forms, with `follow_location` still set to 0 on every outgoing request. The `trim()` character list in the AI service is written without hexadecimal or octal escapes, trimming the same characters.
- Carried over from 1.5.13: the customer name is read from the HikaShop order's billing address, every secret is removed from the log's answer, and each saved secret can be cleared from the settings screen.
- Against 1.5.13 the only differences are the removed file, the added language file, the GPL notice in every PHP file, the deprecation and trim changes, and the version strings.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.14.

## 1.5.13 - December 8, 2026

- Version number: 1.5.13.
- Update type: patch. No change to the send path, the event switches, the templates, the log columns or the screens.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.13.zip`, 119,239 bytes, MD5 `86a8fceb61e8c340d54c2db6b2ebe8de`, SHA-256 `f86695bd4330a7e06aa21211dbba9ca54c831b9fc6551dee622d1aaeb4623eed`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.13
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.13/pkg_whats360_order_alerts-1.5.13.zip
- Contents: `plg_system_whats360` 1.5.13, `plg_hikashop_whats360` 1.5.13, `com_notivane` 1.1.2.
- Changes: the customer name now reaches the message on HikaShop. The bridge read it from four places that are all empty when the order events fire, so the message went out as "Hi, thank you for your order ..." with no name. It now comes from the order's billing address - `$order->cart->billing_address` on a fresh order, and the address row the order points at when a status change carries little more than the order id - with the four earlier candidates kept as fallbacks and no name at all still reading correctly.
- Changes: the answer a send writes to the log has every secret the plugin holds removed from it - the API token, the HookURL secret and the Gemini key, each as sent and URL-encoded - in both modes, where before only the token was removed. Each saved secret also has a tick box beside it on the settings screen that saves an empty value, so a stored secret can be cleared without touching the database; an empty box still keeps the saved value.
- Against 1.5.12 the only differences are those three fixes, the three language files that carry the two new labels, and the version strings.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.13.

## 1.5.12 - December 8, 2026

- Version number: 1.5.12.
- Update type: patch. No change to settings, templates, data or the screens.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.12.zip`, 117,144 bytes, MD5 `cd70533fae443807fc379b75d4fe3a2e`, SHA-256 `a950f9db3b96be8e31419ca14b784fd5d2069661d745ede1aaf8d3ef8ec14db1`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.12
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.12/pkg_whats360_order_alerts-1.5.12.zip
- Contents: `plg_system_whats360` 1.5.12, `plg_hikashop_whats360` 1.5.12, `com_notivane` 1.1.2.
- Changes: `alreadyLogged()` counts a previous attempt as delivered when it was a confirmed send, and also when the service answered with a 2xx that carried no status the plugin could read, so a repeat of the same order, event and recipient is refused. A definite refusal - no answer, a timeout, a 4xx or a 5xx - still leaves the next attempt free.
- Against 1.5.11 the only differences are that method and the version strings.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.12.

## 1.5.11 - December 7, 2026

- Version number: 1.5.11.
- Update type: patch. No change to settings, templates, data or the screens.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.11.zip`, 116,888 bytes, MD5 `eb6e5a55fca4f2dbcc9f9e39b574be1c`, SHA-256 `59f503f0355e54c7d0ead61f7f2fccc2849697e13fecaec1144e6cb37dfcf139`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.11
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.11/pkg_whats360_order_alerts-1.5.11.zip
- Contents: `plg_system_whats360` 1.5.11, `plg_hikashop_whats360` 1.5.11, `com_notivane` 1.1.2.
- Changes: the package installer script class is `Pkg_Whats360_order_alertsInstallerScript` and the system plugin's is `PlgSystemWhats360InstallerScript`, each matching its element, so both scripts run and the log table is created on a fresh install; the package manifest is the first entry in the archive, so Joomla detects it; `admin/src/Model/ReportsModel.php` and the empty folders `admin/src/View/Reports` and `admin/tmpl/reports` are out of the component bundle again.
- Against 1.5.9 the only differences are the two class names, the version strings and those two empty folders.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.11.

## 1.5.10 - December 7, 2026

- Version number: 1.5.10. Withdrawn: it does not install.
- Package file: `pkg_whats360_order_alerts-1.5.10.zip`, 121,398 bytes, MD5 `c3d9f642ee8be41609de24d2b68d201f`, SHA-256 `c1ebfa5f5d5d53cf4cd0b0520f5f6bf377c198d2245df67da7c5e4084d4537cd`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.10
- Why withdrawn: the archive began with a `packages/` directory entry instead of the package manifest, and Joomla answered "Unable to detect manifest file" on install. It also restored `admin/src/Model/ReportsModel.php`, which 1.5.9 did not carry and which no screen calls. 1.5.11 replaces it.
- Kept from this build: the package installer script class name now matches the package element.

## 1.5.9 - December 7, 2026

- Version number: 1.5.9.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.9.zip`, 118,514 bytes, MD5 `892eecff293e9c6f3c582d72c453de68`, SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.9
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.9/pkg_whats360_order_alerts-1.5.9.zip
- Contents: `plg_system_whats360` 1.5.9, `plg_hikashop_whats360` 1.5.9, `com_notivane` 1.1.2.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml served 1.5.9 until 1.5.10 replaced it; it now serves 1.5.11.

## 1.2.7 - December 7, 2026

- Version number: 1.2.7
- Update type: minor. New AI drafts tab and the Write a draft button; new guide structure. No breaking change to settings or data.
- Compatibility: Joomla 5 and 6, PHP 8.1 or later. Installed on Joomla 6.2.2.
- Upgrade requirement: none beyond PHP 8.1.
- Distribution: built and installed on the test site on December 7, 2026. Not submitted to the Joomla Extensions Directory.
- Public release file: `pkg_notivane-1.2.7.zip`, 84,824 bytes, MD5 `429736a2b1da24defbc9637cea709c08`, attached to the GitHub Release v1.2.7.

## 1.2.6 - in test

- Version number: 1.2.6
- Update type: minor. Added the Guide tab and the plugin changes that go with it.
- Distribution: an in-test build, superseded by 1.2.7 before submission. No date recorded.

## 1.2.4 - December 7, 2026

- Version number: 1.2.4
- Update type: patch. Fixes the component manifest so the component installs under the name the code boots, and raises the component to 1.0.3.
- Compatibility: Joomla 5 and 6, PHP 8.1 or later. Installed on Joomla 6.2.2.
- Upgrade requirement: none.
- Distribution: uploaded to the Joomla Extensions Directory on December 7, 2026, pending screening.
- Public release file: `pkg_notivane-1.2.4.zip`, 65,954 bytes, MD5 `aa9615f25585f912046a379bf5c0da8a`, attached to the GitHub Release v1.2.4.

## 1.2.3 - date not recorded

- Version number: 1.2.3
- Update type: patch.
- Distribution: replaced by 1.2.4. Its component manifest had no `<element>`, so the component installed under the wrong name and the log screen answered HTTP 500.

## Public links

- Joomla Extensions Directory listing (not public yet, pending screening): https://extensions.joomla.org/extension/extension-specific/hikashop-extensions/notivane-order-alerts-for-hikashop/
- Update file published for 1.2.4: https://whats360-api.github.io/notivane-order-alerts/pkg_notivane-1.2.4.zip

## Needs Verification

These facts are not in any source available for this repository, so they are marked rather than guessed:

- The first release date of the package, and the full changelog of the versions before 1.2.3.
- The minimum and maximum Joomla version the package officially supports. The manifest targets Joomla 5 and 6; only 6.2.2 was tested.
- The HikaShop versions the plugin was tested against.
- Whether the package runs on Joomla 5 at all, and on sites with a non-default admin language.
- UI screenshots, until they are captured from the test site.

## How a new version is added

The steps are written down in [docs/release-process.md](docs/release-process.md) and bind future work on this repository.
