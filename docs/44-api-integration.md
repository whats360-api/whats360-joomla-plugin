# How the plugin talks to Whats360

Two modes, chosen on the **Plugin** tab under **How messages leave this site**. Both send the same three values: the recipient number, the message text and the customer name. Neither ever changes an order.

## Direct API (default)

- Address: the **Service address** setting, `https://whats360.live/api/v1` by default. The client is `src/Service/Api.php` in `plg_system_whats360`.
- Credentials: the account's API token and the device id, both saved on the Plugin tab. They travel with the request, never in the address, and they are removed from anything the plugin stores or shows.
- The recipient is passed as a WhatsApp address: the number with its country code, followed by `@s.whatsapp.net`.
- `Api::sendText()` sends a text message; `Api::sendMedia()` sends a file by URL with a caption.

## HookURL (advanced)

- Address: an **Incoming** webhook created in the Whats360 dashboard. No token is needed in this mode.
- Body: JSON with exactly three top-level fields, `phone`, `message` and `name`.
- Headers: `Accept` and `Content-Type` set to `application/json`, plus `X-Hook-Secret` when a secret is saved.
- The webhook's **Field Mapping** must be set to those three fields, and its **WhatsApp auto reply** box to `{{message_field}}`. A link with no Incoming webhook behind it answers 200 and sends nothing; the test button tells you which of the two you have.

## Guards in the send path

Both modes go through `src/Service/Sender.php`, which refuses before anything is dialled:

- an address that is not `https`;
- an address that is not a public host: loopback, a private range and a reserved address are refused on the order path as well as on the test button, and the answer is cached per host for the request;
- a request that would follow a redirect: `follow_location` is 0 on every outgoing request, so a 301 or a 302 is reported, not followed.

A definite refusal (no answer, a timeout, a 4xx or a 5xx) leaves the next attempt free. A confirmed send, and a 2xx that carried no status the plugin could read, both block a repeat of the same order, event and recipient: the duplicate guard would rather lose a message than send it twice. Two events on one order that would send exactly the same words send once.

## What the answer is used for

The HTTP code and the service's answer go into the log row. Every secret the plugin holds (the API token, the HookURL secret and the Gemini key, each as sent and URL-encoded) is stripped from that answer before it is stored, so an endpoint that echoes its request headers cannot write a secret into the log.

## AI drafts

**Write a draft** uses Google Gemini with the owner's own API key: `https://generativelanguage.googleapis.com/v1beta/models/`, with the key in the `x-goog-api-key` header. It writes into the message box for the selected event and language and never sends and never saves. A failure puts one translated sentence on the screen and the provider's own text in the Joomla log.

## What leaves the site

- Direct API: the recipient, the message text and the device id, with the account token, to the service address.
- HookURL: the recipient, the message text and the customer name to the webhook address, with the optional secret in a header.
- AI drafts: the brief written for the draft, to Google Gemini, with the owner's key.

Nothing else leaves the site. See [../SECURITY.md](../SECURITY.md).
