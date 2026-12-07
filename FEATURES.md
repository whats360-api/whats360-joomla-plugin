# Features

Everything here exists in version 1.2.7 of Whats360 Order Alerts for Joomla. Nothing is described that the build does not do.

## Order events

Six events, each with its own switch on the Plugin tab:

- Order created: when the store saves a new order.
- Order confirmed: when an order moves to the confirmed status, the step after payment.
- Order shipped: when the order status moves to shipped.
- Order delivered: when the order status moves to delivered.
- Order cancelled: when the order status moves to cancelled.
- Order refunded: when the order status moves to refunded.

The plugin listens to the store's documented order events and never changes an order, a price or a status.

In 1.2.7 the store is HikaShop, which is what was built and verified. VirtueMart, J2Store, Phoca Cart and a generic event that any other extension can call are planned and are not in this build.

## Two ways to send

- **Direct API** (default): the message goes to the Whats360 service API with the account token and the device id. Nothing else is needed.
- **HookURL** (advanced): the message is posted to an Incoming webhook created in the Whats360 dashboard. No token is needed, but nothing is sent until that webhook exists and its field mapping is set to `phone`, `message` and `name`. An optional secret is sent as an `X-Hook-Secret` header.

## Message templates

- The **Templates** tab holds one message per event, with one box per language, so each of the six events can say something different.
- The placeholders `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}` and `{site_name}` are replaced with the order's values when the message is sent.
- The default text ships with the plugin and is edited on the Templates tab.

## AI drafts

- A **Write a draft** button under the Message field.
- Settings on their own tab: AI drafts on/off, the Google Gemini API key, the model, the default language, the default tone (friendly, formal, casual, apologetic, enthusiastic) and the longest message.
- The draft goes into the field for editing. The button never saves and never sends.
- When Google is unreachable, over its limit or refusing the key, the button says which, and the rest of the plugin keeps working.

## Recipients

- One list of numbers, with the country code, one per line or separated by commas.
- The test message goes to the first number in the list.
- A number that is not usable, even after its digits are cleaned, is skipped and the log row says so.

## Log

- The **Message log** screen under Components, Whats360 Order Alerts: read only, newest first. Builds up to 1.2.7 show the entry as Notivane Order Alerts.
- Every attempt is a row, with the event, the order, the recipient, the status, the HTTP code, the message and the service's answer.
- Every skipped event is a row too, with the reason in place of the answer: the HookURL is empty, the API token is empty, the device is empty, there is no recipient, the message is empty, the number is not usable, or the order already received that message.
- Filters: All, Sent, Failed, Skipped.

## Test and status

- **Send a test and show the answer** sends one real message through whichever path is selected and shows exactly what came back. Nothing is saved by testing.
- **Last attempt** on the Plugin tab shows the newest row in the plugin's own log table, exactly as it was written, read only.

## Guide

- A Guide tab inside the plugin settings: the steps from a fresh install to a message arriving (Installation, Connection, Recipients, Templates, AI, Events, Send, Log), the payment methods block, and the support links.

## Package

- One package, `pkg_notivane`, installing the store plugin `plg_hikashop_notivane` and the component `com_notivane`.
- An update server entry in the package manifest, so Joomla can find later versions from the plugin's own update manifest.
