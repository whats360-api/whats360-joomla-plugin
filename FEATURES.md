# Features

Everything here exists in version 1.5.23 of Whats360 Order Alerts for Joomla. Nothing is described that the build does not do.

## Order events

Six events, each with its own switch on the Plugin tab. Order created is on by default; the other five are off until you switch them on.

- Order created: when the store saves a new order.
- Order confirmed: when an order moves to the confirmed status, the step after payment.
- Order shipped: when the order status moves to shipped.
- Order delivered: when the order status moves to delivered.
- Order cancelled: when the order status moves to cancelled.
- Order refunded: when the order status moves to refunded.

The plugin listens to the store's order events and never changes an order, a price or a status. In 1.5.23 the store is HikaShop, the only bridge in the package. VirtueMart, J2Store, Phoca Cart and a bridge for any other extension are planned and are not in this build.

## Two ways to send

- **Direct API** (default): the message goes to the Whats360 service API with the account token and the device id.
- **HookURL** (advanced): the message is posted to an Incoming webhook created in the Whats360 dashboard, as `phone`, `message` and `name`, with the optional secret in an `X-Hook-Secret` header. No token is needed.

## Templates

- One message per event, and one per language inside each event.
- The languages are a comma-separated list you write yourself, for example `en-GB, ar-EG`. Leave it empty to use the site language.
- The message sent is the one for the event that happened, in the language of the order. If there is no box for that language, the same language without its region is used (`ar` for `ar-EG`), then the first box that has text.
- An empty box falls back to the message on the Plugin tab.
- Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`.

## AI drafts

- An **AI drafts** switch. When it is on, a **Write a draft** button appears under the message field.
- The draft is written by Google Gemini with your own API key, and the key is never shown again after it is saved.
- Model, default language, default tone and longest message are settings on the AI drafts tab. Only chat models are listed.
- The button writes into the message field. It never sends and never saves the form.

## Message log

- The **Message log** screen under Components, Whats360 Order Alerts: read only, newest first.
- Columns: ID, When, Event, Order, Recipient, Status, HTTP, Message, Reason, Their answer.
- Filters: All, Sent, Failed, Skipped.
- Every skipped event is a row too, with the reason in place of the answer.

## Terms

- A **Terms** tab with the terms of use for the plugin, read only: licence, what the plugin does, your account and credentials, what leaves the site, who receives messages, no warranty, and how to reach support.

## Guide

- A **Guide** tab with the steps for each tab (Plugin, Templates, AI drafts), the payment methods block, and the support links.

## Languages

- The plugin's admin screens ship in en-GB, ar-EG and ar-AA, so they follow the site language.
- The component ships en-GB.

## Package

- One package, packagename `whats360_order_alerts`, version 1.5.23. It installs the system plugin `plg_system_whats360` 1.5.23, the HikaShop bridge `plg_hikashop_whats360` 1.5.23 and the component `com_notivane` 1.1.3.
- The package manifest carries an update server entry pointing at https://whats360-api.github.io/notivane-order-alerts/updates.xml, so Joomla can find later versions.
