# Events, templates and webhooks

## The six order events

Each event has its own switch on the **Plugin** tab. Only `order_created` is on after install; a new store sends nothing else until the other switches are turned on one by one.

| Event key | Switch setting | Fires when |
|---|---|---|
| `order_created` | `enable_created` (on by default) | The store saves a new order |
| `order_confirmed` | `enable_confirmed` | The order moves to the confirmed status |
| `order_shipped` | `enable_shipped` | The order status moves to shipped |
| `order_delivered` | `enable_delivered` | The order status moves to delivered |
| `order_cancelled` | `enable_cancelled` | The order status moves to cancelled |
| `order_refunded` | `enable_refunded` | The order status moves to refunded |

A switched-off event writes no row and sends nothing. An event key the plugin does not know writes nothing either.

## How the HikaShop bridge raises them

`plg_hikashop_whats360` listens to HikaShop's own order events and maps the HikaShop status to one of the six keys: `created`, `confirmed`, `cancelled`, `refunded`, `shipped`, `delivered`.

A status change reaches HikaShop's listeners with an object that holds only the columns the save touched, so the bridge reads the order number, the total, the currency and the order language from `#__hikashop_order` by the `order_id` the event carries. One read serves all six events.

The bridge then dispatches one plain event for any store to use:

```
onWhats360OrderAlert   with  ['data' => [...order fields...]]
```

That event is the only contract between a store bridge and the system plugin. Another store is supported by writing a bridge that dispatches the same event.

## Templates

- One message per event, and one per language inside each event, on the **Templates** tab.
- The language list is a comma-separated value you write yourself, for example `en-GB, ar-EG`. Empty means the site language.
- The message sent is the one for the event that happened, in the order's language. Without a box for that language, the same language without its region is used (`ar` for `ar-EG`), then the first box that has text.
- An empty box sends the built-in default for that event, not the message on the Plugin tab. The single message on the Plugin tab belongs to `order_created` only.
- Placeholders: `{order_number}`, `{order_total}`, `{order_currency}`, `{customer_name}`, `{site_name}`. A placeholder with no value stays empty; the log's reason column names it.

## Webhooks

The plugin does not receive webhooks; it posts to one. In **HookURL** mode the destination is an **Incoming** webhook in the Whats360 dashboard, and the plugin posts `phone`, `message` and `name` to it. The four steps are in [../INSTALLATION.md](../INSTALLATION.md).

## What was verified

Which events were proven on a real store, and on which build, is recorded in [../COMPATIBILITY.md](../COMPATIBILITY.md) and in the changelog entries of those builds. Nothing here claims an event was proven that was not.
