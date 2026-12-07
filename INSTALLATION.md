# Installation

## Requirements

| Requirement | Value |
|---|---|
| Joomla | 5 or 6. The update manifest targets Joomla 5 and 6; version 1.2.7 was installed on Joomla 6.2.2 |
| PHP | 8.1 or later |
| Store | HikaShop is verified: the plugin listens to its order events. VirtueMart, J2Store, Phoca Cart and a generic event are planned and are not in a released build |
| Whats360 account | Required: its API token, or an Incoming webhook address in HookURL mode |
| Access | A Joomla administrator who can install extensions and enable plugins |

## Install the package

1. In Joomla open **System**, **Install**, **Extensions**.
2. Upload the package ZIP (`pkg_notivane-<version>.zip`) and install it.
3. The package installs the store plugin and the component in one step.

## Enable the plugin

1. Open **System**, **Manage**, **Plugins**.
2. Find **Whats360 Order Alerts** (builds up to 1.2.7 list it as **HikaShop - Notivane Order Alerts for HIKASHOP**).
3. Set **Status** to Enabled and press **Save**.

## First-run setup

1. On the **Plugin** tab, paste the API token from your Whats360 account into **API token**, and the device id into **Device**.
2. If you use HookURL mode instead, choose it in **How messages leave this site** and paste the receiving link into **HookURL**.
3. Put the numbers that receive the message in **Recipients**, with the country code, one per line or separated by commas.
4. Write the message in **Message**.
5. Switch on the events you want: Order created, Order confirmed, Order shipped, Order delivered, Order cancelled, Order refunded.
6. Press **Send a test and show the answer**.

## HookURL mode: the four steps

HookURL sends through an Incoming webhook instead of the API. Before it can send anything, do these once:

1. In your Whats360 dashboard, create a webhook of type **Incoming**. That is what creates a receiving link.
2. Copy the receiving link it shows and paste it into **HookURL**.
3. In that same webhook, set **Field Mapping** to the top-level fields `phone`, `message` and `name`. The plugin sends exactly those three.
4. In that same webhook, fill the **WhatsApp auto reply** box with `{{message_field}}`. An empty auto reply sends nothing, whatever the field mapping says.

The Incoming webhook form also asks for a URL and will not save without one, even though an Incoming webhook never calls it. Put the shop's own address there; it is required by the form and unused.

A link with no Incoming webhook behind it answers 200 and produces no message. The test button tells you which of the two you have.

## Updating

1. Back up the site, the database and the files.
2. Take the package ZIP of the new version from its GitHub Release.
3. Install it over the old one through **System**, **Install**, **Extensions**. The package upgrades in place.
4. Read the new version's entry in [CHANGELOG.md](CHANGELOG.md).

## Uninstalling

Uninstalling the package removes the plugin and the component, and runs the plugin's uninstall SQL, which drops its log table.

## After installation: proving it works

A saved screen is not proof. Proof is a message that arrived and a log row that saw it.

1. Press **Send a test and show the answer** and read the answer.
2. Place a real order in the store with the matching event switched on.
3. Open **Components**, **Whats360 Order Alerts**, **Message log** (builds up to 1.2.7 show the entry as **Notivane Order Alerts**) and read the newest row.
4. If nothing arrived, read the row's status and reason before changing any setting.
