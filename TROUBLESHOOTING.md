# Troubleshooting

Start with **Components**, **Whats360 Order Alerts**, **Message log** (builds up to 1.2.7 show the entry as **Notivane Order Alerts**). Every attempt is a row there, and a skipped row carries the reason.

## No message arrived at all

Open the Message log and read the newest row.

| Reason in the row | What it means | What to do |
|---|---|---|
| Not sent: the HookURL is empty. | HookURL mode is selected and no link is set. | Paste the receiving link, or switch to Direct API. |
| Not sent: the API token is empty. | Direct API mode with no token. | Paste the token on the Plugin tab. |
| Not sent: the device is empty. | Direct API mode with no device. | Paste the device id. |
| Not sent: the API token and the device are both empty. | Direct API mode with neither. | Fill both. |
| Not sent: no recipient number is set. | Recipients is empty. | Add at least one number with its country code. |
| Not sent: the message text is empty. | Message is empty. | Write the message. |
| Not sent: this number is not usable, even after the digits were cleaned. | The number cannot be turned into an international one. | Correct the number, with its country code. |
| Not sent: this order, this event and this number already received a message. | The same message was already sent. | Nothing to do; it is a duplicate guard. |

## The event did not fire

Check the event's switch on the Plugin tab. A switch that is off means nothing is sent, and there is no log row for the event at all.

## The test says the link answered but nothing arrived

A link with no Incoming webhook behind it answers 200 and produces no message. Check that the webhook exists, that its Field Mapping is `phone`, `message` and `name`, and that its WhatsApp auto reply box contains `{{message_field}}`.

## The test asks for a token and a device

The test uses whichever mode is selected. In Direct API mode it needs the token and the device filled in on the screen before it can send.

## The test asks for a recipient

The test message goes to the first number in Recipients. Add a number first.

## The test says the HookURL must start with https

The HookURL field only accepts an `https://` address.

## The component menu entry is missing

The component installs as `com_notivane`. If the package was installed from a build older than 1.2.4, the component was installed under the wrong name and the log screen answered HTTP 500. Install 1.2.4 or later.

## The log screen is empty

Nothing has reached the plugin yet: no order has been created, or the plugin is not enabled. Check the plugin's Status under System, Manage, Plugins.

## The AI writer does nothing

Read the message it shows: AI drafts are switched off, no Gemini key is saved, Google refused the request, the site could not reach Google, the request was blocked, or the answer was empty. The rest of the plugin keeps working either way.
