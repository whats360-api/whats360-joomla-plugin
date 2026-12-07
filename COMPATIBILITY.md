# Compatibility

| Item | Requirement | Status |
|---|---|---|
| Joomla | 5 or 6 | The package manifest targets Joomla 5 and 6 (`[56]\.[0-9]+`) |
| PHP | 8.1 or later | Declared in the package manifest (`<php_minimum>8.1</php_minimum>`) |
| Store | HikaShop, or another store once a bridge ships | Only the HikaShop bridge is in this package |
| Admin languages | en-GB, ar-EG, ar-AA | The plugin's language files ship in all three; the component ships en-GB |

## Stores

| Store | Status |
|---|---|
| HikaShop | **Built.** The bridge `plg_hikashop_whats360` ships in version 1.5.11 |
| VirtueMart | **Planned.** No bridge in a released build, so nothing is tested |
| J2Store | **Planned.** No bridge in a released build, so nothing is tested |
| Phoca Cart | **Planned.** No bridge in a released build, so nothing is tested |
| Any other store or extension | **Planned.** A bridge talks to the system plugin; none ships yet beyond HikaShop |

The plugin listens to the store's order events and never changes an order, a price or a status.

## What was verified

From the test matrix for 1.5.9 (SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`):

- **Package contents, 1.5.11.** The ZIP holds seven entries, the package manifest first, then `script.php`, `license.txt`, `updates.xml` and three extension archives: `plg_system_whats360` 1.5.11, `plg_hikashop_whats360` 1.5.11 and `com_notivane` 1.1.2. Its manifest declares element `pkg_whats360_order_alerts`, version 1.5.11 and PHP 8.1.
- **Update file, 1.5.11.** The update server the package declares serves 1.5.11 with element `pkg_whats360_order_alerts`, and its download URL resolves to the same bytes as the package.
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

- Install and send on 1.5.11. The matrix records no rows for this build; the package was inspected, not installed. **Needs Verification.**
- Joomla 6 with 1.5.9. The 1.5.9 install and send results are from the Joomla 5 test site. **Needs Verification.**
- HikaShop versions other than the one used in these tests. **Needs Verification.**
- VirtueMart, J2Store and Phoca Cart. No bridge is built. **Needs Verification.**
- Multilingual admin screens and sites with a non-default admin language. **Needs Verification.**

## Server

- The site must be able to make outgoing HTTPS requests to the service API in Direct API mode, or to the webhook address in HookURL mode.
- The plugin and the component both use Joomla's own database layer; no extra PHP extension is required beyond what Joomla itself needs.
