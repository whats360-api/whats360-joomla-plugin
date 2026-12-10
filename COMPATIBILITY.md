# Compatibility

| Item | Requirement | Status |
|---|---|---|
| Joomla | 5 or 6 | The update feed the package declares carries `targetplatform` `[56]\.[0-9]+`, and 1.5.23 sent a real storefront order on both: Joomla 5.4.7 with HikaShop 6.8.3, and Joomla 6.2.2 with HikaShop 6.8.4 |
| PHP | 8.1 or later | Not declared in the package manifest: the package format has no element for it, and neither the package manifest nor the two plugin manifests nor the component manifest carries one. 8.1 is the version the code is written for and the version every build was checked on |
| Store | HikaShop, or another store once a bridge ships | Only the HikaShop bridge is in this package |
| Admin languages | en-GB, ar-EG, ar-AA | The plugin's language files ship in all three; the component ships en-GB |

## Stores

| Store | Status |
|---|---|
| HikaShop | **Built.** The bridge `plg_hikashop_whats360` ships in version 1.5.23 |
| VirtueMart | **Planned.** No bridge in a released build, so nothing is tested |
| J2Store | **Planned.** No bridge in a released build, so nothing is tested |
| Phoca Cart | **Planned.** No bridge in a released build, so nothing is tested |
| Any other store or extension | **Planned.** A bridge talks to the system plugin; none ships yet beyond HikaShop |

The plugin listens to the store's order events and never changes an order, a price or a status.

## What was verified

1.5.23 results, from the six acceptance checks the release was signed off on, all on the package with SHA-256 `d87e5255eea55d7d1b39623a81e6f1dca93e51ec0419fd16b847c3c743ee4b5d` (163,436 bytes):

- **Security, 1.5.23.** All 13 items of the security check passed.
- **Scenarios, 1.5.23.** All 26 scenarios of the check list passed.
- **Code review, 1.5.23.** The review of the shipped bytes recorded 10 findings: 9 closed, and one still open and recorded as a known limit.
- **Store, 1.5.23.** A real order placed from the storefront sent a message with the order number, the currency and the total, wrote its log row, and a repeat of the same event was refused.
- **Install, 1.5.23.** Clean install on the Joomla 6.2.2 site with HikaShop 6.8.3, uninstall with nothing left behind, reinstall, and an upgrade in place.
- **Delivery, 1.5.23.** The message arrived in the Whats360 inbox, and the provider id in the log matches the message in the inbox.
- **Package contents and download, 1.5.23.** The ZIP holds seven entries, the package manifest first, then `script.php`, `license.txt`, the package language file `language/en-GB.pkg_whats360_order_alerts.sys.ini` at the path the manifest declares, and three extension archives: `plg_system_whats360` 1.5.23, `plg_hikashop_whats360` 1.5.23 and `com_notivane` 1.1.3. The GitHub release asset and the GitHub Pages copy both download as 162,824 bytes with SHA-256 `b12b97bf8e2e7aaf6fa13d3b2de393a996e795959962d925ba6439106c2f8c63`, the file served now; the 163,436 bytes above is the build the checks were run on.
- **Update file, 1.5.23.** The update server the package declares, https://whats360-api.github.io/notivane-order-alerts/updates.xml, serves 1.5.23 under element `pkg_whats360_order_alerts`, with a download address that resolves to the 162,824-byte package served now, and `targetplatform` `[56]\.[0-9]+`.

Current build, the 1.5.23 rebuild, SHA-256 `b12b97bf8e2e7aaf6fa13d3b2de393a996e795959962d925ba6439106c2f8c63` (162,824 bytes), the file both download addresses serve now:

- **Joomla 5, 1.5.23.** Joomla 5.4.7 with HikaShop Starter 6.8.3. A real order placed from the storefront, B1 at 30.00 EUR with collect on delivery, wrote its log row: event `order_created`, status sent, HTTP 200, provider message id `3EB01BB3C3354D9C39947F`, `success:true`, and the message arrived in the Whats360 inbox at 2026-12-10 20:24:45 UTC.
- **Joomla 6, 1.5.23.** Joomla 6.2.2 with HikaShop 6.8.4. Order 51 (C5F1) went out with HTTP 200 and provider message id `3EB01E1C7C3A997332A65B`.
- **Real WhatsApp delivery, 1.5.23.** Both sends above arrived as real messages on a real WhatsApp device: the Joomla 5 order at 2026-12-10 20:24:45 UTC with provider message id `3EB01BB3C3354D9C39947F`, and the Joomla 6 order 51 (C5F1) with provider message id `3EB01E1C7C3A997332A65B`.

1.5.15 results, from the test matrix for the package with SHA-256 `9139def2c44361b985a6b1cf4049e63c1e15e810c6dd2ff746099c3a0ce2687d` (129,350 bytes):

- **Clean install, 1.5.15, Joomla 6.2.2 with HikaShop 6.8.3.** 1.5.14 was uninstalled, then 1.5.15 installed fresh: four extension records, both plugins enabled, and the log table created.
- **Real sends, 1.5.15.** A real order and a status change each reached the endpoint and were answered HTTP 200.
- **Duplicate guard, 1.5.15.** A repeat is refused per order, per event and per number.
- **Lifecycle events, 1.5.15.** The six events fired in order on one order; a switched-off event wrote no row; two recipients produced two rows; an unknown status wrote nothing.
- **Log and access, 1.5.15.** The hook secret is masked in the log and the clear control works; a 302 is not followed; a guest is refused; a Manager is refused with 403; a request without the CSRF token is refused.
- **Placeholders and language, 1.5.15.** All five placeholders resolved, and an Arabic order took the Arabic template.
- **Back-office order, 1.5.15.** An order created in the back office fired `order_created`.
- **JED Checker, 1.5.15.** 3.3.0 reported no errors and no warnings, with one informational notice.
- **Install and uninstall, 1.5.15, Joomla 5.4.7 and 6.1.2.** Clean on both, including the upgrade in place from 1.5.11 to 1.5.15.
- **Package contents, 1.5.15.** The ZIP holds eight files, the package manifest first, then `script.php`, `license.txt`, `updates.xml`, the package language file `language/en-GB.pkg_whats360_order_alerts.sys.ini` at the path the manifest declares, and three extension archives: `plg_system_whats360` 1.5.15, `plg_hikashop_whats360` 1.5.15 and `com_notivane` 1.1.2. Its manifest names the package `Whats360 Order Alerts`, carries `<packagename>whats360_order_alerts</packagename>` and version 1.5.15, and declares no `<php_minimum>`: the package format has no element for it.
- **Update file, 1.5.15.** The update server the package declares serves 1.5.15 under element `pkg_whats360_order_alerts` (the element belongs to the update stream, not to the package manifest), and its download URL resolves to the same bytes as the package.
1.5.9 results, from the test matrix for SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`:

- **Package contents, 1.5.9.** The ZIP holds `plg_system_whats360` 1.5.9, `plg_hikashop_whats360` 1.5.9 and `com_notivane` 1.1.2, and its manifest declares element `pkg_whats360_order_alerts`, version 1.5.9 and PHP 8.1.
- **Update file, 1.5.9.** The update server the package declares serves 1.5.9 with element `pkg_whats360_order_alerts`, and the download URL resolves to the same bytes as the package.
- **Clean install, 1.5.9, Joomla 5 test site.** The installer showed "Installation of the package was successful", and the installed plugin manifest reads back 1.5.9.
- **Real send, 1.5.9.** HikaShop order 29, status change created to confirmed: log row 21, sent, HTTP 200, WhatsApp message id `3EB0E740D2E32A0B6B8EDF`.
- **Duplicate lock, 1.5.9.** Two identical events fired in parallel on order 41: row 22 sent, row 23 skipped as a duplicate.
- **Multi-language, 1.5.9.** Order 31 with an ar-AA template: row 25, template column `order_created/ar-AA`, message id `3EB003172935392F1BC139`.
- **Unknown event, 1.5.9.** `my_store_order_paid` from an external caller with every switch off produced no row and no message.
- **Open redirect, 1.5.9.** A HookURL that answers 301 is refused, not followed: "Whats360 refused the request (HTTP 301)".
- **Settings test button, 1.5.9.** With the token box empty, one message went out, id `3EB07879EFFF1446199A99`.
- **Lifecycle transitions, 1.5.7.** Confirmed, shipped, delivered, cancelled and refunded were each proven through a real HikaShop status change on 1.5.7. The matrix records no change to the code they cover between that build and 1.5.9.
- **Earlier builds.** 1.2.4 was installed clean on Joomla 6.2.2 and sent a real HikaShop order event with the service answering HTTP 200; 1.2.7 was built and installed on the same site. Those results belong to those builds.

## What was not verified

- An unversioned download address. https://github.com/whats360-api/whats360-joomla-plugin/releases/latest/download/pkg_whats360_order_alerts.zip answers 404: the newest release is a pre-release, GitHub's "latest" still points at v1.5.16, and from v1.5.16 on the files are published under their versioned names only. No stable alias is published for 1.5.23.
- Joomla 6 with 1.5.9. The 1.5.9 install and send results are from the Joomla 5 test site. **Needs Verification.**
- HikaShop versions other than the one used in these tests. **Needs Verification.**
- VirtueMart, J2Store and Phoca Cart. No bridge is built. **Needs Verification.**
- Multilingual admin screens and sites with a non-default admin language. **Needs Verification.**

## Server

- The site must be able to make outgoing HTTPS requests to the service API in Direct API mode, or to the webhook address in HookURL mode.
- The plugin and the component both use Joomla's own database layer; no extra PHP extension is required beyond what Joomla itself needs.
