# User guide

How to do the things the plugin is for, in the order you do them. Every screen name here is the name you see in Joomla.

## 1. Before you start

You need:

- A Joomla 5 or 6 site with a supported store and orders flowing through it. HikaShop is the verified store; VirtueMart, J2Store and Phoca Cart are planned.
- PHP 8.1 or later.
- A Whats360 account, and either its API token or an Incoming webhook address.
- A device on that account, if you use Direct API mode.

## 2. Install and enable

1. Open **System**, **Install**, **Extensions** and upload the package ZIP.
2. Open **System**, **Manage**, **Plugins**, find **Whats360 Order Alerts** (builds up to 1.2.7 list it as **HikaShop - Notivane Order Alerts for HIKASHOP**), set Status to Enabled and save.

## 3. Connect

On the **Plugin** tab:

1. Paste the API token into **API token**.
2. Paste the device id into **Device**.
3. Leave **Service address** as it is unless support tells you otherwise.
4. Save.

Expected result: the values are stored, and the test button can now send.

## 4. Choose how messages leave the site

**Direct API** is the default: the token and the device are enough.

**HookURL** is the advanced choice. It needs no token, but it sends nothing until an Incoming webhook exists in the Whats360 dashboard:

1. Create a webhook of type **Incoming** in the dashboard. That creates a receiving link.
2. Copy the receiving link and paste it into **HookURL**.
3. In the webhook, set **Field Mapping** to `phone`, `message` and `name`.
4. Fill the **WhatsApp auto reply** box with `{{message_field}}`.
5. If the webhook was created with a secret, paste it into **HookURL secret**.

The webhook form asks for a URL and will not save without one, even though an Incoming webhook never calls it. Put the shop's address there.

## 5. Add the recipients

In **Recipients**, put the numbers that receive the message, with the country code, one per line or separated by commas. A number that is not usable, even after its digits are cleaned, is skipped and the log row says so.

## 6. Write the message for each event

Open the **Templates** tab. It holds one message per event, with one box per language, so each event can say something different: Order created, Order confirmed, Order shipped, Order delivered, Order cancelled, Order refunded.

The placeholders `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}` and `{site_name}` are replaced with the order's values when the message is sent. A placeholder the order does not provide is removed from the message instead of being printed as braces.

The default text is:

```
Hi {customer_name}, thank you for your order {order_number} at {site_name}. Total: {order_total} {order_currency}.
```

Save the tab when the messages read the way you want.

## 7. Switch on the events

Choose which events send a message: **Order created**, **Order confirmed**, **Order shipped**, **Order delivered**, **Order cancelled**, **Order refunded**. Order created is on by default; the rest are off.

## 8. Send a test

Press **Send a test and show the answer**. It sends one real message through whichever path is selected, using the values as they are on the screen, and shows exactly what came back. Nothing is saved by testing. In Direct API mode, fill in the token and the device first. The test message goes to the first number in Recipients.

## 9. Read the log

Open **Components**, **Whats360 Order Alerts**, **Message log** (builds up to 1.2.7 show the entry as **Notivane Order Alerts**). Every attempt is there with its status, the HTTP code and the service's answer, and every skipped event says why. Filter by **All**, **Sent**, **Failed** or **Skipped**.

The reasons a row can carry: the HookURL is empty, the API token is empty, the device is empty, the token and the device are both empty, no recipient number is set, the message text is empty, the number is not usable, or this order, this event and this number already received a message.

## 10. Have a message written for you

1. Open the **AI drafts** tab, turn AI drafts on, paste the Google Gemini API key, choose the model, the default language and tone, set the longest message, and save.
2. Press **Write a draft** under **Message**.
3. Read the draft, change it if you like, and save.

The button never saves and never sends. When Google is unreachable, over its limit or refusing the key, the button says which, and the rest of the plugin keeps working.

## 11. Read the guide inside the plugin

The **Guide** tab holds the steps from a fresh install to a message arriving, the payment methods block (Visa, MasterCard, Vodafone Cash, InstaPay and e-wallets) and the support links.

## 12. Prove it works

A saved screen is not proof. Place a real order in the store with the event switched on, then read the newest row in **Message log**. If nothing arrived, read the row's status and reason before changing anything.
