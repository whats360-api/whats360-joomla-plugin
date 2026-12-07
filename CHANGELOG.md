# Changelog

All notable changes to Whats360 Order Alerts for Joomla. The published package files carry the earlier name: `pkg_notivane-<version>.zip`.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and the package follows [Semantic Versioning](https://semver.org/).

Dates are the dates recorded for the build or the upload. Where no date is recorded, this file says so.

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

[1.2.7]: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.2.7
[1.2.4]: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.2.4
