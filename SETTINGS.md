# Settings

Every setting in the package. The plugin settings live on four tabs of one screen: **Plugin**, **Templates**, **AI drafts** and **Guide**. The component adds no settings; it adds the **Message log** screen.

## Plugin tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| Service address (advanced, leave as it is) | URL | `https://whats360.live/api/v1` | The address of the messaging service. Leave it at the default unless the service has told you to use a different one; a wrong value here stops every message. |
| How messages leave this site | list: Direct API (default), HookURL (advanced) | Direct API | Direct API needs only the token and the device. HookURL needs no token, but sends nothing until an Incoming webhook is set up in the Whats360 dashboard, and the steps are shown when you pick it. |
| HookURL | URL | empty | The inbound URL created in the dashboard for one device. Every order message is posted to it as `phone`, `message` and `name`. |
| HookURL secret (optional) | password | empty | Sent as the `X-Hook-Secret` header. Leave it empty only when the HookURL was created without a secret. |
| API token | password | empty | The token of your Whats360 account. The message cannot be sent without it in Direct API mode. |
| Device | text | empty | The device on your Whats360 account that sends the message. |
| Test the connection | button | none | Sends one real message through whichever path is selected, using the values as they are on this screen, and shows exactly what came back. Nothing is saved by testing. |
| Recipients | textarea | empty | The numbers that receive the message, with the country code. One per line, or separated by commas. |
| Last attempt | read-only | none | The newest row in the plugin's own log table, exactly as it was written. |
| Send when an order is created | on/off | on | Sends the message when the store saves a new order. In 1.2.7 the store is HikaShop. |
| Send when an order is confirmed | on/off | off | Sends the message when an order moves to the confirmed status, the step after the payment. |
| Order shipped | on/off | off | Sends when the order status moves to shipped. |
| Order delivered | on/off | off | Sends when the order status moves to delivered. |
| Order cancelled | on/off | off | Sends when the order status moves to cancelled. |
| Order refunded | on/off | off | Sends when the order status moves to refunded. |
| Message | textarea | `Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.` | The message text on the tab itself; per-event messages live on the Templates tab. Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. |
| Write a draft | button | none | The AI writer's button, under the Message field. |

## Templates tab

One message per event, with one box per language.

| Setting | Type | Default | What it does |
|---|---|---|---|
| One message per event | textarea per event | the plugin's default text | The message sent for that event: Order created, Order confirmed, Order shipped, Order delivered, Order cancelled, Order refunded. |
| One box per language | textarea per language | the same text in each box | The message in each language the site offers, so the text follows the order's or the site's language. |

Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. A placeholder the order does not provide is removed from the message instead of being printed as braces.

## AI drafts tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| AI drafts | on/off | off | Turns the **Write a draft** button on. |
| Gemini API key | password | empty | The Google Gemini key used for drafts. |
| Model | list | the plugin's default model | The model that writes the draft. |
| Default language | list | site language | The language a draft is written in. |
| Default tone | list: friendly, formal, casual, apologetic, enthusiastic | friendly | The tone a draft is written in. |
| Longest message | number | plugin default | The longest draft the writer returns. |

## Guide tab

| Setting | Type | Default | What it does |
|---|---|---|---|
| How to use this plugin | read-only text | none | The steps from a fresh install to a message arriving: Installation, Connection, Recipients, Templates, AI, Events, Send, Log, then the payment methods block (Visa, MasterCard, Vodafone Cash, InstaPay and e-wallets) and the support links. |

## Message log screen

Not a setting. It lists every attempt the plugin made, and every reason it did not attempt, newest first, read only.

| Column | Shows |
|---|---|
| ID | The row's id |
| When | When the attempt happened |
| Event | The order event |
| Order | The order in the store |
| Recipient | The number the message went to, or would have gone to |
| Status | Sent, Failed or Skipped |
| HTTP | The code the service answered |
| Message | The message text |
| Reason | Why nothing was sent, on a skipped row |
| Their answer | The service's answer |

Filters: **All**, **Sent**, **Failed**, **Skipped**.

## Placeholders

| Placeholder | Replaced with |
|---|---|
| `{order_number}` | The order number in the store |
| `{order_total}` | The order total |
| `{order_currency}` | The order currency |
| `{customer_name}` | The customer's name on the order |
| `{site_name}` | The site name |
