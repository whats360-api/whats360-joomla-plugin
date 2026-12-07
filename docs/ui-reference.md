# UI reference

The package adds one settings screen with five tabs and one log screen. Every tab, field and option is documented here with what it is for, what you have to fill in, what you should see, and an example.

Defaults and full descriptions of every setting are in [../SETTINGS.md](../SETTINGS.md).

---

## Tab 1: Plugin

**Where it is.** System, Manage, Plugins, **Whats360 Order Alerts**. The tab is the plugin's settings screen.

**Purpose.** Everything the plugin needs to send: where it sends, who it sends as, who receives, and which order events count.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| Service address (advanced, leave as it is) | No | The address of the messaging service. A wrong value stops every message. |
| How messages leave this site | Yes | Direct API (default) or HookURL (advanced). |
| HookURL | In HookURL mode | The inbound URL created in the dashboard for one device. |
| HookURL secret (optional) | No | Sent as the `X-Hook-Secret` header. |
| API token | In Direct API mode | The token of your Whats360 account. |
| Device | In Direct API mode | The device that sends the message. |
| Test the connection | No | Sends one real message and shows exactly what came back. Nothing is saved. |
| Recipients | Yes | The numbers that receive the message, with the country code. |
| Last attempt | No | The newest row in the plugin's log table, read only. |
| Send when an order is created | No | On by default. |
| Send when an order is confirmed | No | Off by default. |
| Order shipped, delivered, cancelled, refunded | No | Off by default. |
| Message | Yes | The text that is sent, with the placeholders `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. |
| Write a draft | No | Appears under the message field when AI drafts is on. Fills the field and never sends. |

**Expected result.** After Save, the plugin is enabled and the settings are stored. Nothing is sent until an order event fires.

---

## Tab 2: Templates

**Where it is.** The second tab of the same settings screen.

**Purpose.** One message per event, and one per language inside each event.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| Languages | No | Language codes separated by commas, for example `en-GB, ar-EG`. One set of boxes is drawn for each. Empty uses the site language. |
| Messages | No | One box per event and per language. Empty falls back to the message on the Plugin tab. |

**Which message is used.** The one for the event that happened, in the language of the order. If that box is empty, the same language without its region (`ar` for `ar-EG`), then the first box that has text, then the Plugin tab message.

---

## Tab 3: AI drafts

**Where it is.** The third tab of the same settings screen.

**Purpose.** Settings for the **Write a draft** button.

**Fields.**

| Field | Required | What it does |
|---|---|---|
| AI drafts | No | Off by default. On shows the button under the message field. |
| Google Gemini API key | To write a draft | Your own key from Google AI Studio. Never shown again after saving; empty keeps the saved key. |
| Model | No | Which Gemini model writes the draft. Only chat models are listed. |
| Default language | No | English by default. |
| Default tone | No | Friendly by default; formal, casual, apologetic and enthusiastic are the others. |
| Longest message | No | 320 characters by default, from 40 to 2000. A longer draft is cut at the last full word. |

**Expected result.** The button writes a draft into the message field. It never sends and never saves the form.

---

## Tab 4: Terms

**Where it is.** The fourth tab of the same settings screen.

**Purpose.** The terms that apply to the plugin, read only: licence, what the plugin does, your account and credentials, what leaves the site, who receives messages, no warranty, and how to reach support.

**Fields.** None. The text is fixed.

---

## Tab 5: Guide

**Where it is.** The fifth tab of the same settings screen.

**Purpose.** The steps for each tab, the payment methods block and the support links.

**Fields.** None. The text is fixed.

---

## Screen 6: Message log

**Where it is.** Components, **Whats360 Order Alerts**. The default screen of the component.

**Purpose.** Every attempt the plugin made, and every reason it did not attempt, newest first. Read only.

**Columns.** ID, When, Event, Order, Recipient, Status, HTTP, Message, Reason, Their answer.

**Filters.** All, Sent, Failed, Skipped.

**Empty state.** "Nothing has been logged yet. No order has reached the plugin."

---

## Screenshots

Screenshots are not published yet. They are added when they are captured from the current build.
