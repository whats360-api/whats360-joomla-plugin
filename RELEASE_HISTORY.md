# Release history

The release record for Whats360 Order Alerts for Joomla. The published package files carry the earlier name: `pkg_notivane-<version>.zip`. Newest first. This record is never rewritten: a new version is added at the top, and an older entry is corrected only when a fact in it was wrong, with the correction stated.

From this point on, this file together with [CHANGELOG.md](CHANGELOG.md) and the GitHub Releases is the official release record for the package. The Joomla Extensions Directory listing and the publishing record are sources, not the record of last resort.

| Version | Release date | Update type | Status | Release files |
|---|---|---|---|---|
| 1.5.10 | December 7, 2026 | Patch: package installer script class name now matches the package element, so the postflight runs on install | Published as GitHub Release v1.5.10 | GitHub Release v1.5.10 |
| 1.5.9 | December 7, 2026 | Package renamed Whats360 Order Alerts; system plugin plus HikaShop bridge; Terms tab; three admin languages | Superseded by 1.5.10 | GitHub Release v1.5.9 |
| 1.2.7 | December 7, 2026 | Minor: AI drafts tab, Write a draft button, restructured guide | Built and installed on the test site, not submitted | GitHub Release v1.2.7 |
| 1.2.6 | In test, date not recorded | Minor: added the Guide tab | Superseded by 1.2.7 before submission | Not archived |
| 1.2.4 | December 7, 2026 | Patch: component manifest element, component 1.0.3 | Uploaded to the Joomla Extensions Directory, pending screening | GitHub Release v1.2.4 |
| 1.2.3 | Date not recorded | Patch | Replaced by 1.2.4 | Not archived |

## 1.5.10 - December 7, 2026

- Version number: 1.5.10.
- Update type: patch. No change to settings, templates, data or the screens.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.10.zip`, 121,398 bytes, MD5 `c3d9f642ee8be41609de24d2b68d201f`, SHA-256 `c1ebfa5f5d5d53cf4cd0b0520f5f6bf377c198d2245df67da7c5e4084d4537cd`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.10
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/latest/download/pkg_whats360_order_alerts.zip
- Contents: `plg_system_whats360` 1.5.10, `plg_hikashop_whats360` 1.5.10, `com_notivane` 1.1.2.
- Change: the package installer script class name now matches the package element (`Pkg_Whats360_order_alertsInstallerScript`), so the postflight runs and both plugins are enabled on install. In 1.5.9 the class was still named `Pkg_NotivaneInstallerScript`, which no longer matches the renamed element.
- Also in the file: the `com_notivane` bundle now carries a read-only `ReportsModel.php` (counts over the log table). No screen, controller or menu in this build calls it.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml serves 1.5.10.

## 1.5.9 - December 7, 2026

- Version number: 1.5.9.
- Package element: `pkg_whats360_order_alerts`.
- Package file: `pkg_whats360_order_alerts-1.5.9.zip`, 118,514 bytes, MD5 `892eecff293e9c6f3c582d72c453de68`, SHA-256 `ff12a0ceb0732cd889fdd64a7cabc3d107b7c24f30df66fcb919e62bcc38416e`.
- Release: https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.9
- Stable download: https://github.com/whats360-api/whats360-joomla-plugin/releases/latest/download/pkg_whats360_order_alerts.zip
- Contents: `plg_system_whats360` 1.5.9, `plg_hikashop_whats360` 1.5.9, `com_notivane` 1.1.2.
- The update file at https://whats360-api.github.io/notivane-order-alerts/updates.xml served 1.5.9 until 1.5.10 replaced it; it now serves 1.5.10.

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
