# Compatibility

| Item | Requirement | Status |
|---|---|---|
| Joomla | 5 or 6 | The package's update manifest targets Joomla 5 and 6 (`[56]\.[0-9]+`) |
| Joomla tested | 6.2.2 | Version 1.2.4 was installed clean on Joomla 6.2.2, and 1.2.7 was built and installed on the same site on December 7, 2026 |
| PHP | 8.1 or later | Declared in the package manifest (`<php_minimum>8.1</php_minimum>`) |
| Store | HikaShop, VirtueMart, J2Store, Phoca Cart, or any extension that calls the plugin's generic event | HikaShop is verified. The other three stores and the generic event are planned and are not in a released build |

## Stores

| Store | Status |
|---|---|
| HikaShop | **Verified.** Version 1.2.4 sent a real order event from HikaShop on the Joomla 6.2.2 test site and the service answered HTTP 200; 1.2.7 was built and installed on the same site |
| VirtueMart | **Planned.** The adapter is not in a released build, so nothing is tested |
| J2Store | **Planned.** The adapter is not in a released build, so nothing is tested |
| Phoca Cart | **Planned.** The adapter is not in a released build, so nothing is tested |
| Any other store or extension | **Planned.** A generic event is planned so another extension can call the plugin; it is not in a released build |

The plugin listens to the store's order events and never changes an order, a price or a status.

## What was verified

- **1.2.4, clean install on Joomla 6.2.2.** The **Notivane Order Alerts** entry appears under Components (the label in that build; the entry is now named Whats360 Order Alerts) and opens `index.php?option=com_notivane`. The Manage screen shows plugin 1.2.4, component 1.0.3 and package 1.2.4. The settings screen and the log screen both open.
- **1.2.4, real send.** A HikaShop order raised `order_created`; the log row shows sent, the service answered HTTP 200, and the message reached the business number only.
- **1.2.4, package check.** JED Checker 3.3.0 ran on the uploaded package with 14 rules: zero errors and zero warnings. It raised three notes: the `en-GB` `sys.ini` file name derived from the package name, the `<php_minimum>` element it does not recognise, and three deprecation notices for `Factory::getConfig()` logged for a future release.
- **1.2.7, built and installed** on the Joomla 6.2.2 test site on December 7, 2026.

## What was not verified

- HikaShop versions other than the one on the test site. **Needs Verification.**
- VirtueMart, J2Store and Phoca Cart. Their adapters are planned and are not in a released build, so nothing is tested. **Needs Verification.**
- The generic event for other extensions. Planned and not in a released build. **Needs Verification.**
- Joomla 5. The package targets it; the test site runs Joomla 6.2.2. **Needs Verification.**
- Multilingual sites and sites with a non-default admin language. **Needs Verification.**

## Server

- The site must be able to make outgoing HTTPS requests to the service API in Direct API mode, or to the webhook address in HookURL mode.
- The component and the plugin both use Joomla's own database layer; no extra PHP extension is required beyond what Joomla itself needs.
