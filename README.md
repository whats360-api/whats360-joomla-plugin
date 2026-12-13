# Whats360 Order Alerts for HikaShop (Joomla)

This repository is named `whats360-joomla-plugin`, and the product it ships is the **HikaShop** plugin: Whats360 Order Alerts for HikaShop, the Joomla plugin for HikaShop stores. The name is historical and stays, because every link to the repository, every release asset and every installed site's update check points at it; renaming it would break those links.

Whats360 Order Alerts connects a Joomla site to your own Whats360 account and sends a chat message when the shop creates an order or changes its status. It listens to the store's order events and never changes an order, a price or a status.

Current version: **1.5.23**. Package name: `Whats360 Order Alerts`, packagename `whats360_order_alerts`.

## About

- Product page: https://affiegy.com/whats360-plugins/joomla-hikashop/
- Joomla Extensions Directory: https://extensions.joomla.org/extension/extension-specific/hikashop-extensions/notivane-order-alerts-for-hikashop/ - listing 18312, as Notivane Order Alerts for HIKASHOP
- Website: https://whats360.live
- Email: info@whats360.live
- WhatsApp: +201030741766
- Support: https://whats360.live/user/tickets

The plugin is older than the Whats360 name. Its earlier name was **Notivane Order Alerts**, and the packages published up to 1.2.7 still carry that name in their file names (`pkg_notivane-<version>.zip`). Those file names are the real names of those packages and are kept as published; from 1.5.9 on the package file is `pkg_whats360_order_alerts-<version>.zip`.

## Download

- This version, from the GitHub release: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.23/pkg_whats360_order_alerts-1.5.23.zip - 162,824 bytes, MD5 `cd40442b84e6059c527ed35f44b17933`, SHA-256 `b12b97bf8e2e7aaf6fa13d3b2de393a996e795959962d925ba6439106c2f8c63`
- The same file, served by GitHub Pages: https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip - HTTP 200, no redirect, the same 162,824 bytes and the same SHA-256
- The user guide, PDF, 25 pages: [docs/Whats360-Order-Alerts-1.5.23-User-Guide.pdf](docs/Whats360-Order-Alerts-1.5.23-User-Guide.pdf) - the same file is attached to the v1.5.23 release: https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.23/Whats360-Order-Alerts-1.5.23-User-Guide.pdf

There is no unversioned link here, on purpose. `.../releases/latest` resolves to v1.5.23, but the release carries the package only under its versioned name, so `.../releases/latest/download/pkg_whats360_order_alerts.zip` answers 404: the address asks for a file name the release does not carry. Both links above name the versioned file.

Update server the package itself declares: https://whats360-api.github.io/notivane-order-alerts/updates.xml - it announces 1.5.23 with the download address of the 1.5.23 package, so Joomla's updater offers 1.5.23 to an installed site. That address is the only update file: the package no longer ships a copy of its own, because the manifest never declared that copy and a file the manifest does not declare is one of the things the JED checker flags.

## The update feed, and why it is hosted in another repository

The update file Joomla reads is served from a second repository, [`whats360-api/notivane-order-alerts`](https://github.com/whats360-api/notivane-order-alerts), over GitHub Pages at https://whats360-api.github.io/notivane-order-alerts/updates.xml. That is the address the package manifest declares, so it is the address every installed site already calls. It serves element `pkg_whats360_order_alerts`, type `package`, client `site`, version **1.5.23**, `targetplatform` `[56]\.[0-9]+`, with a download address that resolves to the 1.5.23 package.

The split is deliberate. The package's declared address was fixed when the plugin still carried the Notivane name, and moving the feed would leave every installed site calling the old address until it is updated by hand. So `notivane-order-alerts` stays the download and update host for this package, and this repository stays the source, the documentation and the releases.

The two are checked against each other: the 1.5.23 file served from Pages is byte for byte the asset attached to release v1.5.23 here, 162,824 bytes with SHA-256 `b12b97bf8e2e7aaf6fa13d3b2de393a996e795959962d925ba6439106c2f8c63`.

## What the package installs

| Extension | Type | Version in 1.5.23 | What it is |
|---|---|---|---|
| `plg_system_whats360` | system plugin | 1.5.23 | The settings screen with its five tabs, the send path and the log table |
| `plg_hikashop_whats360` | HikaShop bridge | 1.5.23 | Listens to HikaShop order events and hands them to the system plugin |
| `com_notivane` | component | 1.1.3 | The **Message log** screen under Components |

## Stores

| Store | Status |
|---|---|
| HikaShop | **Built.** The bridge ships in this package |
| VirtueMart, J2Store, Phoca Cart | **Planned.** No bridge in a released build, so nothing is tested |
| Any other store or extension | **Planned.** The system plugin is the layer a bridge talks to; no other bridge ships yet |

The plugin listens to the store's order events and never changes an order, a price or a status.

## What it does

- Sends one chat message per order event you switch on: order created, confirmed, shipped, delivered, cancelled, refunded.
- Two ways to send: the Direct API (token and device) and HookURL (an Incoming webhook created in the Whats360 dashboard).
- One message per event and per language on the **Templates** tab, with placeholders `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}` and `{site_name}`. An empty box falls back to the message on the Plugin tab.
- AI drafts: a **Write a draft** button under the message field, with the Gemini key, model, language, tone and length on their own tab. It fills the field and never sends.
- A read-only **Message log** of every attempt and every reason it did not attempt, with the HTTP code and the service's answer.
- A **Terms** tab with the terms of use, and a **Guide** tab with the steps from a fresh install to a message arriving.
- The plugin's admin screens are translated into en-GB, ar-EG and ar-AA, so they follow the site language. The component ships en-GB.

## Screenshots

Screenshots of the shipped plugin on a Joomla 6.2.2 site with HikaShop 6.8.3, taken from the user guide in [docs/](docs/Whats360-Order-Alerts-1.5.23-User-Guide.pdf). Nothing in them is a mockup.

**The Plugin tab: the settings screen**

![The Plugin tab of Whats360 Order Alerts for HikaShop](docs/screenshots/plugin-tab.png)

**The Templates tab: one message per event and per language**

![The Templates tab](docs/screenshots/templates-tab.png)

**The Message log screen: every attempt, and every reason it did not attempt**

![The Message log screen](docs/screenshots/message-log.png)

## Requirements

- Joomla 5 or 6. The update feed the package declares carries `targetplatform` `[56]\.[0-9]+`, and 1.5.23 sent a real order on Joomla 5.4.7 and on Joomla 6.2.2.
- PHP 8.1 or later. The package manifest does not declare it: the package format has no element for it, and the Joomla Extensions Directory checker reports one as unknown.
- A store with orders to send. HikaShop is the bridge in this package.
- A Whats360 account, a device on it, and either its API token or an Incoming webhook address.

## Install in short

1. In Joomla open System, Install, Extensions, and upload the package ZIP.
2. Open System, Manage, Plugins, find **Whats360 Order Alerts**, set Status to Enabled and save.
3. On the **Plugin** tab paste the API token and the device id, add the recipient numbers, write the message, switch on the events you want.
4. Press **Test the connection**.
5. Place a real order and read **Components**, **Whats360 Order Alerts**, **Message log**.

Full steps: [INSTALLATION.md](INSTALLATION.md).

## The tabs and screens

| Tab or screen | Where it is | What it holds |
|---|---|---|
| Plugin | Plugin settings | Service address, how messages leave the site (Direct API or HookURL), HookURL and its optional secret, API token, device, test button, recipients, last attempt, the six event switches, the message |
| Templates | Plugin settings | Languages, then one message per event and per language |
| AI drafts | Plugin settings | AI drafts on/off, the Google Gemini API key, the model, the default language, the default tone, the longest message |
| Terms | Plugin settings | The terms of use, read only |
| Guide | Plugin settings | The steps for each tab, the payment methods block and the support links |
| Message log | Components, Whats360 Order Alerts | Every attempt and every skipped event, read only |

The settings screen has five tabs, in this order: Plugin, Templates, AI drafts, Terms, Guide, plus the Message log screen.

Every tab, field and option is documented in [docs/ui-reference.md](docs/ui-reference.md). Settings alone: [SETTINGS.md](SETTINGS.md).

## Versions

| Version | Date | Status |
|---|---|---|
| 1.5.23 | December 9, 2026 | Current. Published as GitHub Release v1.5.23 and listed on the Joomla Extensions Directory (listing 18312) |
| 1.5.22 | December 9, 2026 | Superseded. Published as GitHub Release v1.5.22, a pre-release |
| 1.5.21 | December 9, 2026 | Superseded. Published as GitHub Release v1.5.21, a pre-release |
| 1.5.20 | December 9, 2026 | Superseded. Published as GitHub Release v1.5.20, a pre-release |
| 1.5.19 | December 9, 2026 | Superseded. Published as GitHub Release v1.5.19, a pre-release |
| 1.5.18 | December 9, 2026 | Superseded. Published as GitHub Release v1.5.18, a pre-release |
| 1.5.17 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.17, a pre-release |
| 1.5.16 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.16, not marked pre-release. No changelog entry was written for it |
| 1.5.15 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.15 |
| 1.5.14 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.14 |
| 1.5.13 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.13 |
| 1.5.12 | December 8, 2026 | Superseded. Published as GitHub Release v1.5.12 |
| 1.5.11 | December 7, 2026 | Superseded. Published as GitHub Release v1.5.11 |
| 1.5.10 | December 7, 2026 | Withdrawn. Its archive order stopped Joomla detecting the manifest, so it does not install |
| 1.5.9 | December 7, 2026 | Superseded. Published as GitHub Release v1.5.9 |
| 1.2.7 | December 7, 2026 | Superseded. Built and installed on the Joomla 6.2.2 test site, not submitted |
| 1.2.6 | In test, date not recorded | Superseded by 1.2.7 before submission |
| 1.2.4 | December 7, 2026 | Superseded. Uploaded to the Joomla Extensions Directory, pending screening |
| 1.2.3 | Date not recorded | Replaced by 1.2.4 |

Full history: [CHANGELOG.md](CHANGELOG.md) and [RELEASE_HISTORY.md](RELEASE_HISTORY.md). Release files are attached to GitHub Releases.

## Documentation

| File | What it covers |
|---|---|
| [docs/ui-reference.md](docs/ui-reference.md) | Every tab, field, option, required input and expected result |
| [docs/ar/GUIDE.md](docs/ar/GUIDE.md) | الدليل العربي الكامل: المتطلبات، التثبيت، كل إعداد، ربط واتساب، الاختبار، الأسئلة الشائعة، حل المشاكل |
| [docs/LISTING.md](docs/LISTING.md) | JED listing text, English and العربية: short description, long description, feature bullets, directory fields |
| [FEATURES.md](FEATURES.md) | What the plugin does, by area |
| [INSTALLATION.md](INSTALLATION.md) | Install, update and first-run setup |
| [USER_GUIDE.md](USER_GUIDE.md) | Step-by-step tasks |
| [SETTINGS.md](SETTINGS.md) | Every setting with its type, default and effect |
| [COMPATIBILITY.md](COMPATIBILITY.md) | Joomla, PHP and store requirements and what was tested |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md) | Why a message did not go out, and what to do |
| [FAQ.md](FAQ.md) | Short answers to common questions |
| [SECURITY.md](SECURITY.md) | How the plugin handles tokens and data |
| [CHANGELOG.md](CHANGELOG.md) | Version by version |
| [RELEASE_HISTORY.md](RELEASE_HISTORY.md) | The release record |
| [docs/release-process.md](docs/release-process.md) | The update protocol that binds future releases |
| [docs/public-sources.md](docs/public-sources.md) | Where every fact here comes from |
| [docs/source-structure.md](docs/source-structure.md) | The package, the component and the plugins, and how they fit together |
| [docs/api-integration.md](docs/api-integration.md) | How the plugin talks to Whats360: both modes, the guards, what leaves the site |
| [docs/events.md](docs/events.md) | The six order events, the templates and the webhook fields |
| [docs/updates.md](docs/updates.md) | The update files, and what the live one serves today |
| [docs/package-files.md](docs/package-files.md) | What is inside the package ZIP, entry by entry |
| [CONTRIBUTING.md](CONTRIBUTING.md) | How to propose a change, and the rules this repository keeps |

## Links

- Product page: https://affiegy.com/whats360-plugins/joomla-hikashop/
- Whats360: https://whats360.live
- Joomla Extensions Directory, listing 18312: https://extensions.joomla.org/extension/extension-specific/hikashop-extensions/notivane-order-alerts-for-hikashop/ - the directory lists it as Notivane Order Alerts for HIKASHOP, version 1.5.23, Joomla 5 and 6, free, GPLv2 or later. Its download button points at the GitHub Pages copy of the 1.5.23 package.
- Whats360 terms: https://affiegy.com/whats360-terms/
- Whats360 privacy policy: https://whats360.live/privacy

## Support

- Account and dashboard: https://whats360.live/user/
- Walkthrough video: https://youtu.be/-T4ANjGTJ34
- Video playlist: https://www.youtube.com/playlist?list=PLYCgFoF0S_CxXOUIHBJqlv88rwu_PrhuC
- Open a ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 ([chat on WhatsApp with a message pre-filled](https://wa.me/201030741766?text=%D9%85%D8%B1%D8%AD%D8%A8%D9%8B%D8%A7%D8%8C%20%D8%AC%D8%A7%D9%8A%20%D9%85%D9%86%20%D8%A8%D9%84%D8%AC%D9%86%20Whats360%20Order%20Alerts%20%D8%B9%D9%84%D9%89%20%D8%AC%D9%88%D9%85%D9%84%D8%A7%20%D9%88%D8%B9%D8%A7%D9%8A%D8%B2%20%D9%85%D8%B3%D8%A7%D8%B9%D8%AF%D8%A9))

The product is Whats360 Order Alerts; Whats360 is also the messaging service it sends through. Earlier builds carried the previous name, Notivane Order Alerts for HIKASHOP, and the published package files up to 1.2.7 still use it (`pkg_notivane-<version>.zip`). Those file names are the real names of those packages and are kept as they are.

## Contact / التواصل

- Whats360 business WhatsApp: **+201030741766**
- WhatsApp link: **https://wa.me/201030741766**
