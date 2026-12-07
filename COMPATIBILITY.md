# Compatibility

| Item | Requirement | Status |
|---|---|---|
| Joomla | 5 or 6 | The package's update manifest targets Joomla 5 and 6 (`[56]\.[0-9]+`) |
| Joomla tested | 6.2.2 | Version 1.2.4 was installed clean on Joomla 6.2.2, and 1.2.7 was built and installed on the same site on December 7, 2026 |
| PHP | 8.1 or later | Declared in the package manifest (`<php_minimum>8.1</php_minimum>`) |
| HikaShop | Required | The plugin listens to HikaShop's order events |

## What was verified

- **1.2.4, clean install on Joomla 6.2.2.** The **Notivane Order Alerts** entry appears under Components and opens `index.php?option=com_notivane`. The Manage screen shows plugin 1.2.4, component 1.0.3 and package 1.2.4. The settings screen and the log screen both open.
- **1.2.4, real send.** A HikaShop order raised `order_created`; the log row shows sent, the service answered HTTP 200, and the message reached the business number only.
- **1.2.4, package check.** JED Checker 3.3.0 ran on the uploaded package with 14 rules: zero errors and zero warnings. It raised three notes: the `en-GB` `sys.ini` file name derived from the package name, the `<php_minimum>` element it does not recognise, and three deprecation notices for `Factory::getConfig()` logged for a future release.
- **1.2.7, built and installed** on the Joomla 6.2.2 test site on December 7, 2026.

## What was not verified

- HikaShop versions other than the one on the test site. **Needs Verification.**
- Joomla 5. The package targets it; the test site runs Joomla 6.2.2. **Needs Verification.**
- Multilingual sites and sites with a non-default admin language. **Needs Verification.**

## Server

- The site must be able to make outgoing HTTPS requests to the service API in Direct API mode, or to the webhook address in HookURL mode.
- The component and the plugin both use Joomla's own database layer; no extra PHP extension is required beyond what Joomla itself needs.
