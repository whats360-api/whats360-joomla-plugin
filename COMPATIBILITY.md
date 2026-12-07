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
| HikaShop | **Built.** The bridge `plg_hikashop_whats360` ships in version 1.5.9 |
| VirtueMart | **Planned.** No bridge in a released build, so nothing is tested |
| J2Store | **Planned.** No bridge in a released build, so nothing is tested |
| Phoca Cart | **Planned.** No bridge in a released build, so nothing is tested |
| Any other store or extension | **Planned.** A bridge talks to the system plugin; none ships yet beyond HikaShop |

The plugin listens to the store's order events and never changes an order, a price or a status.

## What was verified

- **Package contents, version 1.5.9.** The ZIP holds `plg_system_whats360` 1.5.9, `plg_hikashop_whats360` 1.5.9 and `com_notivane` 1.1.2, and its manifest declares element `pkg_whats360_order_alerts`, version 1.5.9 and PHP 8.1.
- **Update file.** The update server the package declares serves version 1.5.9 with element `pkg_whats360_order_alerts` and a download URL that resolves to the same bytes as the package.
- **Earlier builds.** 1.2.4 was installed clean on Joomla 6.2.2 and sent a real HikaShop order event with the service answering HTTP 200; 1.2.7 was built and installed on the same site. Those results belong to those builds, not to 1.5.9.

## What was not verified

- A clean install of 1.5.9 on a Joomla site, and a real send from 1.5.9. **Needs Verification.**
- Joomla 5. The manifest targets it; no test site result is recorded for it. **Needs Verification.**
- HikaShop versions other than the one used in the earlier tests. **Needs Verification.**
- VirtueMart, J2Store and Phoca Cart. No bridge is built. **Needs Verification.**
- Multilingual sites and sites with a non-default admin language. **Needs Verification.**

## Server

- The site must be able to make outgoing HTTPS requests to the service API in Direct API mode, or to the webhook address in HookURL mode.
- The plugin and the component both use Joomla's own database layer; no extra PHP extension is required beyond what Joomla itself needs.
