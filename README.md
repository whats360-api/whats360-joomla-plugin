# Whats360 Order Alerts

Order alerts for Joomla shops running HikaShop.

The package is installed and listed in Joomla as **Whats360 Order Alerts** (packagename `whats360_order_alerts`), the bridge plugin is **Whats360 Order Alerts - HikaShop**, and the log component is **Whats360 Order Alerts**. This repository, and the family table below, call it Whats360 Order Alerts for Joomla only to tell it apart from the VirtueMart package. When the shop creates an order or moves it to another status, the plugin sends one WhatsApp message from your own Whats360 account to the numbers you choose. Every attempt, and every reason an attempt was not made, is written to a log screen inside Joomla with the HTTP code and the service's own answer. A failed message can be sent again from that log, by hand or on a schedule.

- Current version: **1.5.23**, package `pkg_whats360_order_alerts-1.5.23.zip`, 163,436 bytes, SHA-256 `d87e5255eea55d7d1b39623a81e6f1dca93e51ec0419fd16b847c3c743ee4b5d`
- Licence: GNU General Public License v2 or later
- Platform: Joomla 5 or 6 with HikaShop
- Author: Whats360, https://whats360.live

| Where to go | Address |
|---|---|
| User guide, PDF, 24 pages | https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.23/Whats360-Order-Alerts-1.5.23-User-Guide.pdf |
| Download the package | https://github.com/whats360-api/whats360-joomla-plugin/releases/download/v1.5.23/pkg_whats360_order_alerts-1.5.23.zip |
| The same file, served by GitHub Pages | https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip |
| Release notes | https://github.com/whats360-api/whats360-joomla-plugin/releases/tag/v1.5.23 |
| Update feed the package declares | https://whats360-api.github.io/notivane-order-alerts/updates.xml |
| Joomla Extensions Directory listing 18312 | https://extensions.joomla.org/extension/extension-specific/hikashop-extensions/notivane-order-alerts-for-hikashop/ |

Two notes about those links. The release is published as a pre-release, so GitHub's "latest" still points at v1.5.16 and there is no unversioned download address; both links above name the versioned file. The JED listing was submitted and is pending screening, so its page shows nothing to the public yet. And the update feed at the address above still announces **1.5.15**, so Joomla's updater does not offer 1.5.23 by itself yet; install the 1.5.23 ZIP by hand until the feed is brought up to date. This is a known gap, recorded in [docs/updates.md](docs/updates.md).

---

## 1. What this plugin does

A HikaShop shop already stores every order in Joomla. This plugin reads those orders and turns them into chat messages. Nothing else changes: it does not touch an order, a price, a status or a customer record.

What a shop owner gets:

- A WhatsApp message on their own phone the moment an order arrives, instead of refreshing the HikaShop orders screen.
- The same for the later steps they care about: confirmed, shipped, delivered, cancelled, refunded.
- A message in the shop's own words, with the order number, the total and the customer name filled in.
- A log screen that answers "did it send, to whom, and what did the service say" a month later, with a button to send a failed message again.
- A guide and the terms of use inside the plugin, so the person who installs it does not need to find a manual.

It is built for the person who runs the store, not for a developer. One package, one settings screen, one log.

**What it never does**

- It never changes an order, a price, a status or a customer record. It reads the order and sends a message.
- It sends nothing until a token and a device (or a HookURL), at least one recipient number, and the event you want are all set.
- The optional AI button writes text into the message box only. It never sends a message and never saves the form.

## 2. What it can do

**Alert whoever needs to know.** Send to the shop's own numbers, to the customer's phone number from the order, or to both. Recipients are typed once, with the country code; `{customer_phone}` on a line of its own adds the number on the order.

**Send only the events you switch on.** Six switches, one per order event. Order created is on by default, the other five are off, so a fresh install sends one message per order and nothing more until you ask for more.

**Say the right thing at each step.** Write one message that fits every event, or one message per event, or one per event and per language. An empty box always falls back to the main message, so a shop that writes a single sentence keeps working.

**Put the order's own values in the text.** Five placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}` and `{site_name}`. A value the order does not have takes its label with it, so the customer never reads "Total: .".

**Write the message for you, if you want.** The AI drafts tab turns on a **Write a draft** button. It writes a draft with Google Gemini using your own API key, puts it in the message box, and stops there. You read it, change it, and save it yourself.

**Tell you the truth before you go live.** The test button sends one real message through the path you selected, with the values on the screen, and prints exactly what the service answered.

**Send a failed message again.** A failed row in the log has a button that repeats it. A button over the table repeats every failed row that still has its text and its address. And a scheduled task repeats transport and server failures on its own, three attempts per row, for rows up to a day old.

**Keep a record you can read.** Every attempt and every skip is a row in the Message log, with the exact text, the recipient, the HTTP code and the service's reply.

**Work without a token on the site, if that is what you need.** Direct API mode uses the token and the device. HookURL mode posts to an Incoming webhook in your dashboard and holds no token at all.

**Speak your language.** The admin screens are translated into English, Arabic (`ar-EG` and `ar-AA`), and follow the site language.

**Run next to the VirtueMart package.** Both Joomla packages can be installed and enabled on the same site. They are separate extensions with separate settings and separate log tables, and they were installed side by side on the same Joomla 5 test site.

## 3. How to use it

### Step 1. Install the package

In the Joomla administrator open **System**, **Install**, **Extensions**, choose `pkg_whats360_order_alerts-1.5.23.zip` on the Upload Package File tab, and upload it. Joomla answers with the package name and the extensions it installed.

If you see **Missing manifest file**, the ZIP was unpacked and repacked, or the upload was cut short. Download the release again and upload the file untouched.

### Step 2. Enable the plugin

Open **System**, **Manage**, **Plugins**, search for `Whats360`, and set **Whats360 Order Alerts** to Enabled. Save.

The package installs three things: the system plugin (the settings screen, the send path, the retry engine and the log table), the HikaShop bridge (which reads HikaShop's order events), and the component that draws the Message log. The installer enables them; confirm the green tick anyway, because a plugin someone disabled by hand stays disabled through an update.

### Step 3. Get the token and the device from your account

Sign in at https://whats360.live/user/.

- The **API token** is the token of your account. Treat it like a password: anyone who has it can send from your account.
- The **Device** is the name of the device on the account that will send, for example `whats360user`. A device has to be connected to a phone once, with the pairing code in the dashboard; after that it stays connected.

HookURL mode does not use either of them. See section 9 if you want that path instead.

### Step 4. Fill the Plugin tab

Open the plugin from **System**, **Manage**, **Plugins**. The screen has five tabs: Plugin, Templates, AI drafts, Terms and Guide. On a fresh install a wizard on the first tab walks the same steps; once you have saved, it is gone.

1. Leave **Service address** at its default and **How messages leave this site** on Direct API.
2. Paste the token into **API token**. The box is blank on load even when a token is saved; the line under it says whether a value is stored.
3. Type the device name into **Device**.
4. Add the numbers that should receive the alert in **Recipients**, one per line or separated by commas, with the country code and no leading zero.
5. Press **Save**.

### Step 5. Switch on the events you want

On the same tab, **Send when an order is created** is already on. Switch on confirmed, shipped, delivered, cancelled or refunded if you want those too. A switch that is off writes nothing at all, not even a log row.

### Step 6. Write the message

The **Message** box starts with:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

That sentence suits the created event and reads oddly on a cancellation. Either put `{order_status}` in it, or write a separate text per event on the **Templates** tab. Press **Save**.

### Step 7. Test the connection

Press **Test the connection**. It sends one real message to the first number in Recipients, using the values on the screen, and prints the service's own reply. If the message is on the phone, the setup works. Nothing is saved by testing, and the test is logged like a real send.

### Step 8. Place one real order and read the log

Place a small order in the shop, then open **Components**, **Whats360 Order Alerts**, **Message log**. The newest row should say `sent` with a 2xx HTTP code, the exact text that went out and the service's answer. That row is the proof the whole path works, and it is the first thing support asks for later.

### Everyday use

- **Change the wording:** edit the Message box, or a template on the Templates tab, and save. The next order uses it.
- **Add a language:** type the language codes on the Templates tab, for example `en-GB, ar-EG`, press Save, and one set of boxes appears for each. A message goes out in the language of the order.
- **Repeat a failed message:** open the Message log, find the `failed` row, press the button on it. The same row is updated with the new result; no new row and no new event.
- **Repeat everything that failed:** the button over the table does that, up to fifty rows at a time, oldest first.
- **Turn the automatic retry off or change its pace:** the retry switch and the minutes between attempts are on the Plugin tab.
- **Find out why nothing arrived:** open the Message log and read the newest row from left to right, then read Their answer.

## 4. What is coming next

- **More stores.** HikaShop is the store this build was built and verified against. J2Store, Phoca Cart and a generic event that any other extension can call are planned, and are not in a released build. Until a bridge ships, nothing is tested for those stores and the plugin has no events to listen to.
- **The update feed.** The package declares an update server, but the file served at that address still announces 1.5.15, so Joomla does not offer 1.5.23 on its own yet. Bringing the served feed up to the current version is the next piece of work on the release side.
- **The Joomla Extensions Directory listing.** Listing 18312 was submitted and is pending screening.

Nothing in this list has a date.

## 5. Stability: what happens when things go wrong

This is the part that decides whether you can trust the plugin on a live shop. Each answer below is what the 1.5.23 code does.

### When the network drops or the service does not answer

- Each message is one HTTP request with a timeout. There is no queue in front of it: the first attempt happens during the request that created the order event.
- If the service cannot be reached, the row is written with status `failed` and HTTP code `0`, and the reason names what the plugin understood. Nothing was delivered.
- If the service answers with an error, the row keeps that HTTP code and the service's own answer in **Their answer**. A 401 or 403 means the credentials were refused, 429 a rate or plan limit, 404 usually a wrong service address or a device that does not exist on the account, 5xx a problem on the service side.
- The order itself is never affected. The plugin reads the order and sends a message; a failed send changes nothing in HikaShop.
- A broken bridge must never break a checkout: if the event cannot even be dispatched, the error is written to Joomla's own log under the `plg_system_whats360` category rather than thrown at the shop.

### The three ways a failed message is sent again

1. **The button on the row.** The owner pressing it is a decision, not an accident, so this path skips the same-text check.
2. **The button over the table.** Every failed row that still holds its text and its address, up to fifty at a time.
3. **The scheduled task.** The plugin offers a routine to Joomla's own scheduler (**System**, **Scheduled Tasks**, task type `plg_system_whats360.retry`). It retries transport and server failures only: no answer, a timeout, a 5xx. A 4xx or a settings error is not retried, because it would fail the same way and hammer the API.

All three do the same thing: they send the text stored in the row to the address stored in the row, and they update that same row. No new row, no new event. Three attempts per row, then the row is marked as given up. Rows older than a day are left alone. The retry switch and the interval between attempts (default 10 minutes, 1 to 1440) are settings on the Plugin tab.

### Why a message is never sent twice

Four checks, in this order, before any request:

1. **The event switch.** A switched off event returns before anything is read, so it writes nothing and sends nothing.
2. **The same text.** If the exact same text already went to that order and that number, the second copy is skipped. This matters on a shop whose event boxes are still empty: the same sentence can reach the customer twice under two event names, and the second copy reads as a mistake.
3. **A lock per order, event and number.** Before the send, the plugin takes a MySQL named lock built from the event, the order id and the recipient. Two requests arriving together cannot both pass the check and both send; the second writes a `skipped` row that says it was in progress.
4. **The log is the memory.** A message counts as already sent for that order, event and recipient when a row exists with status `sent`, or with status `failed` and a 2xx HTTP code (the service accepted the request but the answer had no status the plugin could read). In both cases the second attempt is skipped, because a second copy to a customer is worse than a message that may not have arrived.

The other side of the same rule: a definite failure is not counted as sent, so a retry is free to try again.

Consequences worth knowing:

- The same number typed twice in Recipients is sent to once.
- An order that moves between two statuses that map to the same event sends one message and one `skipped` row.
- One message goes out per order, per event and per number. Two recipients get two rows.
- A retry never creates a second message for a customer who already has it.

### What gets logged, and what does not

**Logged, always:**

- Every attempt, with the event, the order id, the recipient address in the form `201030741766@s.whatsapp.net`, the status, the HTTP code, the exact text that was sent and the service's answer verbatim.
- Every skip, with the sentence that says why, before any request is made.
- The result of every retry, written over the row it retried.
- The test button, as a test row with order `0`.

**Not logged, on purpose:**

- An event whose switch is off. Nothing is written at all.
- An order that fires no event at all, such as a status your shop added with no switch behind it, or a save that did not change the status.
- Any secret. The token, the HookURL secret and the Gemini key are stripped out of the answer column before the row is written.

The log table is `#__notivane_order_alerts_log`. The VirtueMart package in this family uses its own table, `#__whats360vm_order_alerts_log`, and neither reads the other.

### When the settings are incomplete

The plugin checks the settings before it reads the order, and writes one `skipped` row with a sentence rather than failing quietly: the token is empty, the device is empty, both are empty, the HookURL is empty, no recipient number is set, the message is empty, or the number is not in a form the service accepts (a local number with a leading zero, or fewer than eight digits). Nothing else about the order is affected: the store keeps working, the order is stored, and the log tells you which box to fill.

## 6. The Whats360 plugin family

Whats360 ships three plugins. They share the same settings shape, the same two ways to send, the same log screen and the same rules about sending twice. What differs is the store each one talks to.

| Plugin | Platform and store | Repository | Package |
|---|---|---|---|
| Whats360 Notifications for WordPress | WordPress 6.0 or later, with or without a store. WooCommerce, Easy Digital Downloads, SureCart, FluentCart, Ecwid, MemberPress, WP Simple Pay, Salla and Zid each get their own tab | https://github.com/whats360-api/whats360-wordpress-plugin | `notivane-order-alerts-1.1.7.zip` |
| Whats360 Order Alerts for Joomla (this repository) | Joomla 5 or 6 with HikaShop | https://github.com/whats360-api/whats360-joomla-plugin | `pkg_whats360_order_alerts-1.5.23.zip` |
| Whats360 Order Alerts for VirtueMart | Joomla 5 with VirtueMart | https://github.com/whats360-api/whats360-virtuemart-plugin | `pkg_whats360_vm_alerts-1.0.1.zip` |

**Which one to install**

- A WordPress site: the WordPress plugin. It is the only one that also sends site events (new post, comment, user) and the only one with manual sends and campaigns.
- A Joomla site running HikaShop: this package. It has the HikaShop bridge, and it is the one with the retry buttons and the scheduled retry.
- A Joomla site running VirtueMart: the VirtueMart package. It has the VirtueMart bridge.
- A Joomla site running both stores: install both Joomla packages. They install as separate extensions with separate settings and separate log tables, and they were tested side by side on the same Joomla 5 site.

**What all three share**

- Messages go out from a device on your own Whats360 account, so the recipient sees a number they may already know.
- Two transports: the Direct API with a token and a device, or a HookURL from an Incoming webhook.
- A read-only log of every attempt and every skip, with the service's own answer.
- The same placeholder rules: a value the order does not have takes its label with it.
- The same promise: the plugin reads the store's events and never changes an order, a price, a status or a customer record.

## 7. Requirements

| Requirement | Value | If it is missing |
|---|---|---|
| Joomla | Joomla 5 or 6. The package manifest targets both | The package does not install |
| HikaShop | A HikaShop shop with orders flowing through it | The plugin installs but has no order events to listen to |
| PHP | 8.1 or later. The package manifest does not declare it, because the package format has no element for it and the JED checker reports one as unknown | An older PHP stops the plugin from loading |
| Whats360 account | The account's API token and a connected device, or an Incoming webhook address in HookURL mode | Nothing can be sent, and the log says which value is missing |
| Access | A Joomla administrator who can install extensions and enable plugins | The settings screen needs `core.manage` on plugins, and the test button the same |

## 8. What the package installs

| Extension | Type | Version in 1.5.23 | What it is |
|---|---|---|---|
| `plg_system_whats360` | system plugin | 1.5.23 | The settings screen with its five tabs, the send path, the test button, the retry engine and the log table |
| `plg_hikashop_whats360` | HikaShop bridge | 1.5.23 | Listens to HikaShop order events and hands the order values to the system plugin. No settings of its own |
| `com_notivane` | component | 1.1.3 | The **Message log** screen under Components. Read only, with the retry buttons |

## 9. The API token, the device, and the two transports

### Direct API mode (the default)

1. Sign in at https://whats360.live/user/.
2. Copy the account's API token.
3. Copy the name of a connected device. If there is none, create one and pair it with a phone using the code the dashboard shows.
4. Paste both into the Plugin tab and save.

Both values are stored in the site database. The token is never shown again after it is saved, and it is never written into the log, the page or an error message.

### HookURL mode (advanced)

HookURL mode holds no token on the site. Each message is posted to a receiving link, and the dashboard device behind that link sends it. Four conditions have to hold, and the Plugin tab prints them: an Incoming webhook exists, its link is pasted into **HookURL**, its field mapping is the top level fields `phone`, `message` and `name`, and its WhatsApp auto reply box holds `{{message_field}}`. An empty auto reply sends nothing, whatever the field mapping says. A receiving link with no webhook behind it answers 200 and produces no message, which is why the test button exists.

**HookURL secret** is optional. When it is set it travels as the `X-Hook-Secret` header. A saved secret is never shown again; leave the box empty to keep it, or tick **Remove the saved value**.

## 10. Every screen and every field

### The Plugin tab

| Field | Type | Default | What it does |
|---|---|---|---|
| Service address (advanced - leave as it is) | URL | `https://whats360.live/api/v1` | The address of the messaging service. A wrong value here stops every message |
| How messages leave this site | list: Direct API (default), HookURL (advanced) | Direct API | Direct API needs only the token and the device. HookURL needs no token, but sends nothing until an Incoming webhook is set up |
| HookURL | URL | empty | The inbound link created in the dashboard for one device. Every order message is posted to it as `phone`, `message` and `name` |
| HookURL secret (optional) | password | empty | Sent as the `X-Hook-Secret` header. Leave it empty only when the HookURL was created without a secret |
| API token | password | empty | The token of your Whats360 account. Leave the box empty to keep the saved token, or tick **Remove the saved value** to delete it |
| Device | text | empty | The device on your account that sends the message |
| Test the connection | button | none | Sends one real message through the selected path, using the values on the screen, and shows exactly what came back. Nothing is saved by testing |
| Recipients | textarea | empty | The numbers that receive the message, with the country code. One per line, or separated by commas. `{customer_phone}` on a line of its own also sends to the phone on the order |
| Last attempt | read-only | none | The newest row in the plugin's own log table, exactly as it was written |
| Retry failed messages automatically | on/off | on | Lets the scheduled task repeat transport and server failures on its own |
| Minutes between retries | number | 10 | How long the scheduled task waits between two attempts on the same row, from 1 to 1440 |
| Send when an order is created | on/off | on | Sends the message when HikaShop saves a new order |
| Send when an order is confirmed | on/off | off | Sends the message when an order moves to the confirmed status |
| Order shipped | on/off | off | Sends when the order status moves to shipped |
| Order delivered | on/off | off | Sends when the order status moves to delivered |
| Order cancelled | on/off | off | Sends when the order status moves to cancelled |
| Order refunded | on/off | off | Sends when the order status moves to refunded |
| Message | textarea | `Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.` | The text that is sent. Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}` |
| Write a draft | button | none | Fills the message field with a draft you can edit. Nothing is sent by this button |

**How a typed number becomes an address:** everything that is not a digit is dropped; a number starting with `00` has the two zeros removed; a number that still starts with a single `0` is refused, as is one with fewer than eight digits; the same number typed twice is sent to once.

### The Templates tab

| Field | Type | Default | What it does |
|---|---|---|---|
| Languages | text | empty | The language codes you write messages in, separated by commas, for example `en-GB, ar-EG`. One set of boxes is drawn for each one. Empty uses the site language |
| Messages | one box per event and per language | empty | The message sent is the one for the event that happened, in the language of the order. An empty box falls back to the message on the Plugin tab |

### The AI drafts tab

| Field | Type | Default | What it does |
|---|---|---|---|
| AI drafts | on/off | off | Shows the **Write a draft** button under the message field |
| Google Gemini API key | password | empty | Your own key from Google AI Studio. Stored with the plugin settings, never shown again after saving, sent only to Google and only when you press the button. Empty keeps the saved key; **Remove the saved key** deletes it |
| Model | list | `gemini-3.5-flash-lite` | Which Gemini model writes the draft. Only chat models are listed |
| Default language | list | English | The language a draft is written in. The person writing a draft can pick another one for that draft |
| Default tone | list | friendly | How a draft sounds: friendly, formal, casual, apologetic or enthusiastic |
| Longest message | number | 320 | The most characters a draft may have, from 40 to 2000. A longer draft is cut at the last full word |

### The Terms tab

The terms that apply to this version, read only: the licence, what the plugin does and does not do to an order, that the credentials are yours, what leaves the site (the order details go to the Whats360 service, and the situation, tone, language and placeholder names go to Google only when you press the AI button), the need for the recipient's consent, the no-warranty line and the support routes.

### The Guide tab

The steps from a fresh install to a message arriving, tab by tab, with the support links: the account panel, the walkthrough video, the video playlist, a ticket from inside the account, and WhatsApp support on 201030741766.

### The Message log

**Components**, **Whats360 Order Alerts**, **Message log**. Every attempt and every reason it did not attempt, newest first, read only apart from the retry buttons. Filters: All, Sent, Failed, Skipped, each with the count of the whole table.

| Column | What it holds |
|---|---|
| ID | The row number. A number is never reused |
| When | The date and time the row was written, in the site's timezone |
| Event | `order_created`, `order_confirmed`, `order_shipped`, `order_delivered`, `order_cancelled`, `order_refunded`, or the test event |
| Order | The HikaShop order id. `0` on a test row |
| Recipient | The WhatsApp address the message went to, in the form `201030741766@s.whatsapp.net` |
| Status | `sent`, `failed` or `skipped` |
| HTTP | The code the service answered with. `0` means no answer arrived at all |
| Message | The exact text that was sent, or would have been sent |
| Reason | The plugin's own sentence: why it was skipped, what went wrong, or which template the text came from |
| Their answer | The service's reply, verbatim, with every secret removed |

A `failed` row also carries a button that repeats it, and the table carries a button that repeats every failed row.

## 11. The six events, and the HikaShop statuses

The bridge reads the HikaShop status of the order and fires the event that belongs to it. The switch for that event decides whether anything is sent. A status with no event behind it, including a custom status your shop added, sends nothing and writes nothing, and a save that did not change the status is not a status change.

| Event | HikaShop status that fires it | Default |
|---|---|---|
| Order created | `created`, raised when HikaShop creates the order | On |
| Order confirmed | `confirmed` | Off |
| Order shipped | `shipped` | Off |
| Order delivered | `delivered` | Off |
| Order cancelled | `cancelled` | Off |
| Order refunded | `refunded` | Off |

The order number, the total and the currency are always read from the order row itself, never from the object a status change carries, so a message never shows a partial or stale order.

## 12. The message placeholders

Five placeholders work in the Message box and in every template on the Templates tab. They are replaced with the order's values at the moment the message is sent.

| Placeholder | What it becomes | When it has no value |
|---|---|---|
| `{order_number}` | The order number as HikaShop shows it | The order id is the fallback |
| `{order_total}` | The order total as stored on the order | The stored total, not the unit price |
| `{order_currency}` | The currency code of the order | Empty only when the order has no currency |
| `{customer_name}` | The name on the order | The word there is used, so the message still reads |
| `{site_name}` | The name of your Joomla site | Never empty |

A placeholder with no value takes its label with it, a placeholder the plugin does not know is removed, and spaces and doubled punctuation left behind are cleaned up before sending. Write them exactly as printed, with the braces and in lower case.

## 13. Troubleshooting

| Symptom | What it means | The fix |
|---|---|---|
| Orders arrive, nothing is sent, the log says a setting is empty although it is saved | An older build | Install 1.5.23 over it |
| The token box looks empty after a reload | This is how it works: a saved secret is never sent back to the browser | Look at the line under the box. It says whether a value is stored |
| HTTP 0 in a failed row | The request never completed: wrong service address, a firewall or DNS on the server | Check the Service address, then the server's outbound HTTPS |
| HTTP 401 or 403 | The service refused the credentials | Check the token in the dashboard, paste it again, save |
| HTTP 429 | A rate or message limit was reached | Wait, and check the plan in the account |
| HTTP 404 | Usually a wrong service address, or a device that does not exist on the account | Check both |
| HTTP 5xx | The service had a problem | The row is retried by the scheduled task if automatic retry is on, or by the button on the row |
| A skipped row says the same text was already sent | The duplicate guard doing its job on a shop whose event boxes are empty | Write a different text per event on the Templates tab if the wording should differ |
| A skipped row says the message was already sent | The duplicate guard doing its job | Nothing to do |
| A local number was accepted and the service refused it | An older build | Install 1.5.23, then use the international form with no leading zero |
| Joomla does not offer the update | The update feed still announces 1.5.15 | Install the 1.5.23 ZIP by hand; see [docs/updates.md](docs/updates.md) |

**Before you go live**

- The plugin is enabled and the component shows as enabled.
- The token and the device are saved, or HookURL mode has all four steps done.
- At least one recipient number is in international form, with no leading zero.
- Only the events you want are switched on, and the message suits them.
- The test button answers with a success headline, and its row is in the log.
- One real order was placed and its row appears with the status `sent`.

## 14. Install, upgrade, uninstall

**Install.** System, Install, Extensions, upload the ZIP. The installer enables the three extensions and tells you where to go next.

**Upgrade.** Install the new package over the old one: it upgrades in place and keeps every setting, every template, the AI key and every row in the Message log. The package declares an update server, `https://whats360-api.github.io/notivane-order-alerts/updates.xml`, so once that feed announces the current version Joomla will offer it under **System**, **Update**, **Extensions**. Today it announces 1.5.15, so install by hand. Take a backup before any update: an update replaces files, and the Message log is the first thing support asks for.

**Uninstall.** System, Manage, Extensions, select the package and uninstall. The three extensions, the Components menu item, the files and the log table all go, and the log rows go with the table.

## 15. Licence, version and changelog

GNU General Public License version 2 or later. The full text ships in the package as `license.txt`.

Current version **1.5.23**, 9 December 2026, published as a pre-release. The release line since 1.5.16 has been: the retry engine and its scheduled task (1.5.18), the per message lock and the duplicate rules (1.5.8 and after), reading the order row rather than the event object (1.5.20), and the HikaShop bridge reading status changes only when the status actually moved. Earlier builds carried the previous name, Notivane Order Alerts for HIKASHOP, and the published package files up to 1.2.7 still use it (`pkg_notivane-<version>.zip`); those file names are the real names of those packages and are kept as they are.

Two 1.6.0 release candidates (v1.6.0-rc1 and v1.6.0-rc2) were published on 8 December 2026 and are marked pre-release; the 1.5.23 line was published after them on 9 December 2026 and is the release this documentation describes. If you installed a 1.6.0 release candidate, install 1.5.23 over it.

Full history: [CHANGELOG.md](CHANGELOG.md) and [RELEASE_HISTORY.md](RELEASE_HISTORY.md).

## 16. Documentation in this repository

| File | What it covers |
|---|---|
| [INSTALLATION.md](INSTALLATION.md) | Install, update and first-run setup |
| [USER_GUIDE.md](USER_GUIDE.md) | Step-by-step tasks |
| [SETTINGS.md](SETTINGS.md) | Every setting with its type, default and effect |
| [docs/ui-reference.md](docs/ui-reference.md) | Every tab, field, option, required input and expected result |
| [FEATURES.md](FEATURES.md) | What the plugin does, by area |
| [COMPATIBILITY.md](COMPATIBILITY.md) | Joomla, PHP and store requirements and what was tested |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md) | Why a message did not go out, and what to do |
| [FAQ.md](FAQ.md) | Short answers to common questions |
| [SECURITY.md](SECURITY.md) | How the plugin handles tokens and data |
| [docs/api-integration.md](docs/api-integration.md) | How the plugin talks to Whats360: both modes, the guards, what leaves the site |
| [docs/events.md](docs/events.md) | The six order events, the templates and the webhook fields |
| [docs/updates.md](docs/updates.md) | The update files, and what the live one serves today |
| [docs/package-files.md](docs/package-files.md) | What is inside the package ZIP, entry by entry |
| [CHANGELOG.md](CHANGELOG.md) | Version by version |
| [RELEASE_HISTORY.md](RELEASE_HISTORY.md) | The release record |
| [CONTRIBUTING.md](CONTRIBUTING.md) | How to propose a change, and the rules this repository keeps |

## 17. Support

- Whats360: https://whats360.live
- Account and dashboard: https://whats360.live/user/
- Open a ticket: https://whats360.live/user/tickets
- WhatsApp support: 201030741766 (https://wa.me/201030741766)
- Walkthrough video: https://youtu.be/-T4ANjGTJ34
- Video playlist: https://www.youtube.com/playlist?list=PLYCgFoF0S_CxXOUIHBJqlv88rwu_PrhuC
- Whats360 terms: https://affiegy.com/whats360-terms/
- Whats360 privacy policy: https://whats360.live/privacy

The product is Whats360 Order Alerts; Whats360 is also the messaging service it sends through. The Joomla Extensions Directory listing 18312 is still titled "Notivane Order Alerts for HIKASHOP", the name the product carried before it became Whats360 Order Alerts; the listing is left as it was submitted, and the package's own name is the one above.
