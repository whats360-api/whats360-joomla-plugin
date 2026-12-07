# Whats360 Order Alerts for Joomla

Whats360 Order Alerts connects a Joomla site to your own Whats360 account and sends a chat message when the store creates an order or changes its status. It listens to the store's documented order events and never changes an order, a price or a status.

HikaShop is the store it was built and verified against. VirtueMart, J2Store, Phoca Cart and a generic event that any other extension can call are planned; see [COMPATIBILITY.md](COMPATIBILITY.md).

The package installs two extensions:

- **plg_hikashop_notivane**: the plugin. Its settings screen is where the token, the device, the recipients, the events and the message live.
- **com_notivane**: the component, which adds the **Message log** screen under Components.

The element names are the ones in the released package. Builds up to 1.2.7 list the plugin as **HikaShop - Notivane Order Alerts for HIKASHOP** and the component as **Notivane Order Alerts** under Components. The product is now Whats360 Order Alerts.

- Whats360: https://whats360.live
- Licence: GPL-2.0-or-later (see [LICENSE](LICENSE))

## What it does

- Sends one chat message per order event you switch on: order created, confirmed, shipped, delivered, cancelled, refunded.
- Two ways to send: the Direct API (token and device) and HookURL (an Incoming webhook created in the Whats360 dashboard).
- One message per event, with one box per language on the Templates tab, and placeholders for the order number, total, currency, customer name and site name.
- AI drafts: a **Write a draft** button under the message field, with the Gemini key, model, language, tone and length set on its own tab.
- A read-only **Message log** of every attempt and every reason it did not attempt, with the HTTP code and the service's answer.
- A **Guide** tab inside the plugin settings with the steps from a fresh install to a message arriving.

## Requirements

- Joomla 5 or 6. The package's update manifest targets Joomla 5 and 6, and version 1.2.7 was installed on Joomla 6.2.2.
- PHP 8.1 or later.
- A supported store with orders to send. HikaShop is the verified one; VirtueMart, J2Store and Phoca Cart are planned.
- A Whats360 account, a device on it, and either its API token or an Incoming webhook address.

## Install in short

1. In Joomla open System, Install, Extensions, upload the package ZIP.
2. Open System, Manage, Plugins, then **Whats360 Order Alerts** (builds up to 1.2.7 list it as **HikaShop - Notivane Order Alerts for HIKASHOP**). Set Status to Enabled and save.
3. On the **Plugin** tab paste the API token and the device id, add the recipient numbers, write the message, switch on the events you want.
4. Press **Send a test and show the answer**.
5. Place a real order and read **Components**, **Whats360 Order Alerts**, **Message log** (builds up to 1.2.7 show the entry as **Notivane Order Alerts**).

Full steps: [INSTALLATION.md](INSTALLATION.md).

## The tabs and screens

| Tab or screen | Where it is | What it holds |
|---|---|---|
| Plugin | Plugin settings | Token, device, recipients, how messages leave the site (Direct API or HookURL), HookURL and its optional secret, the six order event switches, the test button, the last attempt, the advanced service address |
| Templates | Plugin settings | One message per event, with one box per language |
| AI drafts | Plugin settings | AI drafts on/off, the Gemini API key, the model, the default language, the default tone, the longest message |
| Guide | Plugin settings | The steps from a fresh install to a message arriving, the payment methods block and the support links |
| Message log | Components, Whats360 Order Alerts | Every attempt and every skipped event, read only |

The settings screen has four tabs, in this order: Plugin, Templates, AI drafts, Guide, plus the Message log screen. The extra screens of the WordPress plugin (Connection, Devices, Send, Campaigns, Templates, Reports, Subscription, Terms of Use) are not part of it.

Every tab, field and option is documented in [docs/ui-reference.md](docs/ui-reference.md). Settings alone: [SETTINGS.md](SETTINGS.md).

## Versions

| Version | Date | Status |
|---|---|---|
| 1.2.7 | December 7, 2026 | Aligned the guide with the WordPress guide and added the payment methods block. Built and installed on the Joomla 6.2.2 test site, not yet submitted |
| 1.2.6 | In test, date not recorded | Added the Guide tab; superseded by 1.2.7 |
| 1.2.4 | December 7, 2026 | Uploaded to the Joomla Extensions Directory, pending screening |
| 1.2.3 | Date not recorded | Replaced by 1.2.4 |

Full history: [CHANGELOG.md](CHANGELOG.md) and [RELEASE_HISTORY.md](RELEASE_HISTORY.md). Release files are attached to GitHub Releases.

## Documentation

| File | What it covers |
|---|---|
| [docs/ui-reference.md](docs/ui-reference.md) | Every tab, field, option, required input and expected result |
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

## Links

- Whats360: https://whats360.live
- Joomla Extensions Directory listing (not public yet, pending screening): https://extensions.joomla.org/extension/extension-specific/hikashop-extensions/notivane-order-alerts-for-hikashop/
- Update file: https://whats360-api.github.io/notivane-order-alerts/pkg_notivane-1.2.4.zip
- Whats360 terms: https://affiegy.com/whats360-terms/
- Whats360 privacy policy: https://whats360.live/privacy

## Support

- Account and dashboard: https://whats360.live/user/
- Walkthrough video: https://youtu.be/-T4ANjGTJ34
- Video playlist: https://www.youtube.com/playlist?list=PLYCgFoF0S_CxXOUIHBJqlv88rwu_PrhuC
- Open a ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 ([chat on WhatsApp with a message pre-filled](https://wa.me/201030741766?text=%D9%85%D8%B1%D8%AD%D8%A8%D9%8B%D8%A7%D8%8C%20%D8%AC%D8%A7%D9%8A%20%D9%85%D9%86%20%D8%A8%D9%84%D8%AC%D9%86%20Whats360%20Order%20Alerts%20%D8%B9%D9%84%D9%89%20%D8%AC%D9%88%D9%85%D9%84%D8%A7%20%D9%88%D8%B9%D8%A7%D9%8A%D8%B2%20%D9%85%D8%B3%D8%A7%D8%B9%D8%AF%D8%A9))

The product is Whats360 Order Alerts; Whats360 is also the messaging service it sends through. Earlier builds carry the previous name, Notivane Order Alerts for HIKASHOP, and the published package files still use it (`pkg_notivane-<version>.zip`). Those file names are the real names of the published packages and are kept as they are.
