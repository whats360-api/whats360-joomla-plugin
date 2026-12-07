# Settings

Every setting in the package. The plugin settings live on five tabs of one screen: **Plugin**, **Templates**, **AI drafts**, **Terms** and **Guide**. The component adds no settings; it adds the **Message log** screen.

## Plugin tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| Service address (advanced, leave as it is) | URL | `https://whats360.live/api/v1` | The address of the messaging service. A wrong value here stops every message. |
| How messages leave this site | list: Direct API (default), HookURL (advanced) | Direct API | Direct API needs only the token and the device. HookURL needs no token, but sends nothing until an Incoming webhook is set up in the dashboard. |
| HookURL | URL | empty | The inbound URL created in the dashboard for one device. Every order message is posted to it as `phone`, `message` and `name`. |
| HookURL secret (optional) | password | empty | Sent as the `X-Hook-Secret` header. Leave it empty only when the HookURL was created without a secret. |
| API token | password | empty | The token of your Whats360 account. The message cannot be sent without it in Direct API mode. |
| Device | text | empty | The device on your Whats360 account that sends the message. |
| Test the connection | button | none | Sends one real message through whichever path is selected, using the values as they are on this screen, and shows exactly what came back. Nothing is saved by testing. |
| Recipients | textarea | empty | The numbers that receive the message, with the country code. One per line, or separated by commas. |
| Last attempt | read-only | none | The newest row in the plugin's own log table, exactly as it was written. |
| Send when an order is created | on/off | on | Sends the message when the store saves a new order. |
| Send when an order is confirmed | on/off | off | Sends the message when an order moves to the confirmed status, the step after the payment. |
| Order shipped | on/off | off | Sends when the order status moves to shipped. |
| Order delivered | on/off | off | Sends when the order status moves to delivered. |
| Order cancelled | on/off | off | Sends when the order status moves to cancelled. |
| Order refunded | on/off | off | Sends when the order status moves to refunded. |
| Message | textarea | `Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.` | The text that is sent. Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. |

## Templates tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| Languages | text | empty | The language codes you write messages in, separated by commas, for example `en-GB, ar-EG`. One set of boxes is drawn for each one. Empty uses the site language. |
| Messages | one box per event and per language | empty | The message sent is the one for the event that happened, in the language of the order. An empty box falls back to the message on the Plugin tab. |

## AI drafts tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| AI drafts | on/off | off | Shows the **Write a draft** button under the message field. |
| Google Gemini API key | password | empty | Your own key from Google AI Studio. Stored with the plugin settings, never shown again after saving, sent only to Google and only when you press the button. Empty keeps the key you already saved. |
| Model | list | `gemini-3.5-flash-lite` | Which Gemini model writes the draft. Only chat models are listed. |
| Default language | list | English | The language a draft is written in. The person writing a draft can pick another one for that draft. |
| Default tone | list | friendly | How a draft sounds: friendly, formal, casual, apologetic or enthusiastic. |
| Longest message | number | 320 | The most characters a draft may have, from 40 to 2000. A longer draft is cut at the last full word. |

## Terms tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| Terms of use | read-only | none | The terms that apply to the plugin, and the ways to reach support. |

## Guide tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| How to use this plugin | read-only | none | The steps from a fresh install to a message arriving, the payment methods block and the support links. |

## Message log screen

No settings. It lists every attempt and every skipped event with the filters All, Sent, Failed and Skipped, newest first, read only.
