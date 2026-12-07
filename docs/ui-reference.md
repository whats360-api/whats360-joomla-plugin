# UI reference

The package adds one settings screen with four tabs and one log screen. Every tab, field and option is documented here with what it is for, what you have to fill in, what you should see, and an example.

Defaults and full descriptions of every setting are in [../SETTINGS.md](../SETTINGS.md).

---

## Tab 1: Plugin

**Where it is.** System, Manage, Plugins, **Whats360 Order Alerts**. Builds up to 1.2.7 list it as **HikaShop - Notivane Order Alerts for HIKASHOP**. The tab is the plugin's settings screen.

**Purpose.** Everything the plugin needs to send: the token or webhook, the device, the recipients, the message, and which order events send.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| Service address (advanced, leave as it is) | No | The address of the messaging service. A wrong value stops every message. |
| How messages leave this site | Yes | Direct API (default) or HookURL (advanced). |
| HookURL | Only in HookURL mode | The inbound URL created in the dashboard for one device. |
| HookURL secret (optional) | No | Sent as the `X-Hook-Secret` header. |
| API token | Only in Direct API mode | The token of your Whats360 account. |
| Device | Only in Direct API mode | The device that sends. |
| Test the connection | No | Sends one real message and shows the answer. |
| Recipients | Yes | The numbers that receive the message, with the country code. |
| Last attempt | Read only | The newest row in the plugin's own log table. |
| Send when an order is created | No | Order created event. |
| Send when an order is confirmed | No | Order confirmed event. |
| Order shipped | No | Order shipped event. |
| Order delivered | No | Order delivered event. |
| Order cancelled | No | Order cancelled event. |
| Order refunded | No | Order refunded event. |
| Message | Yes | The text, with placeholders. |
| Write a draft | No | Opens the AI writer for the message. |

**How to use.** Fill the token or the HookURL, the device, the recipients and the message, switch on the events, save, then press Test the connection.

**Expected result.** The plugin saves the settings and the test shows exactly what the service answered. In HookURL mode the steps for creating the Incoming webhook are shown under the mode list.

**Example.** A shop switches on Order created and Order shipped only, writes `Hi {customer_name}, your order {order_number} is on its way.` in Message, adds two owner numbers in Recipients, and presses Send a test and show the answer.

**Required inputs, summarised.** Direct API mode: API token, Device, Recipients, Message, at least one event. HookURL mode: HookURL with a live Incoming webhook behind it, Recipients, Message, at least one event.

---

## Tab 2: Templates

**Where it is.** The second tab of the plugin settings screen.

**Purpose.** One message per event, with one box per language.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| Message for each event | Yes, for the events you switch on | The text sent for Order created, Order confirmed, Order shipped, Order delivered, Order cancelled and Order refunded. |
| One box per language | Yes, for the languages you use | The message in each language the site offers. |

**Placeholders.** `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. A placeholder the order does not provide is removed from the message instead of being printed as braces.

**How to use.** Open the tab, write the message for each event you switched on, in each language you send in, and save.

**Expected result.** The event sends the message written for it in the matching language.

**Example.** Order shipped says `Hi {customer_name}, your order {order_number} is on its way.` while Order created keeps the default thank-you text.

---

## Tab 3: AI drafts

**Where it is.** The second tab of the same plugin settings screen.

**Purpose.** Settings for the AI writer behind the **Write a draft** button.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| AI drafts | No | Turns the button on. |
| Gemini API key | Yes, for drafts | The Google Gemini key. |
| Model | No | The model that writes the draft. |
| Default language | No | The language a draft is written in. |
| Default tone | No | friendly, formal, casual, apologetic or enthusiastic. |
| Longest message | No | The longest draft the writer returns. |

**How to use.** Turn AI drafts on, paste the key, choose the model, language, tone and length, save. Then press **Write a draft** under the Message field on the Plugin tab.

**Expected result.** A draft appears in the Message field, ready to edit. Nothing is saved and nothing is sent by the button. When the writer cannot work, it says why: drafts are off, no key is saved, Google refused the request, the site could not reach Google, the request was blocked, or the answer was empty.

**Example.** The shop turns drafts on with a friendly tone and a 300 character limit, presses Write a draft under Message, reads the Arabic draft, edits one line, and saves.

---

## Tab 4: Guide

**Where it is.** The third tab of the same plugin settings screen.

**Purpose.** The steps from a fresh install to a message arriving, plus the payment methods and the support links.

**Fields.** None to fill. The tab is read only.

**What it holds.** Installation, Connection, Recipients, Templates, AI, Events, Send and Log steps; the payment methods block (Visa, MasterCard, Vodafone Cash, InstaPay and e-wallets); the support link and the account link.

**How to use.** Read it once, in order, when you set the plugin up. It is the same sequence as [../USER_GUIDE.md](../USER_GUIDE.md).

---

## Screen 5: Message log

**Where it is.** Components, **Whats360 Order Alerts**. Builds up to 1.2.7 show the entry as **Notivane Order Alerts**. The default screen of the component.

**Purpose.** Every attempt the plugin made, and every reason it did not attempt, newest first. Read only.

**Columns.** ID, When, Event, Order, Recipient, Status, HTTP, Message, Reason, Their answer.

**Filters.** All, Sent, Failed, Skipped.

**Required inputs.** None.

**How to use.** Open it when a message did not arrive. Read the newest row's Status, then its Reason or Their answer.

**Expected result.** Every attempt has a row, including the ones that were skipped, so nothing disappears silently. When nothing has happened yet, the screen says: "Nothing has been logged yet. No order has reached the plugin."

**Example.** An order was created but no message arrived. The newest row shows Status Skipped and Reason "Not sent: no recipient number is set." The shop adds a number in Recipients and saves.

---

## Screenshots

Screenshots of each tab and of the log screen are kept in [../assets/screenshots/](../assets/screenshots/) and indexed in [../assets/README.md](../assets/README.md).
