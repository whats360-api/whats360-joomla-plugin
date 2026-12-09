# Source structure

This repository holds the source of the Joomla package and its documentation. The built package is not committed here: it is attached to the GitHub Release of its version.

## The package and its three extensions

One Joomla package installs three extensions in a single step:

| Extension | Type | What it is |
|---|---|---|
| `plg_system_whats360` | system plugin | The settings screen, the send path, the templates, the AI drafts and the log table |
| `plg_hikashop_whats360` | HikaShop plugin | The bridge: it turns HikaShop order events into one plain event for the system plugin |
| `com_notivane` 1.1.3 | component | The read-only **Message log** screen under Components |

`src/` is the package root exactly as it ships:

```
src/
  pkg_whats360_order_alerts.xml    the package manifest
  script.php                       the package installer script
  updates.xml                      the update file the package ships
  license.txt                      GNU GPL version 2 or later
  language/                        the package's own en-GB language file
  plg_system_whats360/             the system plugin, unpacked
  plg_hikashop_whats360/           the HikaShop bridge, unpacked
  com_notivane/                    the component, unpacked
```

In the built package the three trees are zipped into `packages/` and declared by the manifest. The trees here are the readable source of exactly those archives.

## How a message travels

1. HikaShop saves an order or changes its status and raises its own event.
2. `plg_hikashop_whats360` (`src/Extension/Whats360.php`) maps the HikaShop status to one of six event keys, reads the order row from `#__hikashop_order` by `order_id`, and dispatches one plain event, `onWhats360OrderAlert`, carrying that data.
3. `plg_system_whats360` (`src/Extension/Whats360.php`, `onWhats360OrderAlert()`) checks the switch for that event, builds the message from the template for that event and language, and sends it through `src/Service/Sender.php`.
4. `Sender` sends it either to the Whats360 API or to the Incoming webhook, and returns the HTTP code and the service's answer.
5. The result is written to `#__notivane_order_alerts_log`, which is what the Message log screen reads. A skipped event is a row too, with the reason in place of the answer.

Nothing in this path changes an order, a price or a status.

## The system plugin

| Path | What it holds |
|---|---|
| `whats360.php` | The entry point the installer looks for; Joomla loads the class through the provider |
| `services/provider.php` | Registers the extension class with Joomla's container |
| `whats360.xml` | The manifest: namespace, script file, uninstall SQL, folders, languages and every setting, grouped in five fieldsets (basic, templates, ai, terms, guide) |
| `src/Extension/Whats360.php` | The listener `onWhats360OrderAlert()`, the AJAX endpoint `onAjaxWhats360()`, the scheduler task list `onTaskOptionsList()` and the task itself `onExecuteTask()`, plus the duplicate guard and the log writes |
| `src/Service/Sender.php` | The two send modes, the https and public-host guards, and the removal of secrets from the stored answer |
| `src/Service/Api.php` | The Direct API client; base address `https://whats360.live/api/v1` by default |
| `src/Service/Ai.php` | The Google Gemini client used by **Write a draft**; it only fills a field |
| `src/Service/Template.php` | The placeholders and the per-event, per-language template lookup |
| `src/Service/Retry.php` | The automatic retry: three attempts, rows from the last 24 hours, one pass at a time |
| `src/Service/Notice.php`, `Steps.php`, `Terms.php`, `Payments.php` | The check lines, the first-run card, the Terms text and the payment methods block |
| `src/Admin/TabInterface.php`, `TabRegistry.php`, `src/Admin/Tab/Whats360Tab.php` | The admin tab registry and the plugin's own tab |
| `fields/` | The custom form fields: wizard, check, secret, aikey, aibutton, templates, terms, guide, hooksteps, lastattempt |
| `sql/uninstall.mysql.utf8.sql`, `sql/uninstall.pgsql.utf8.sql` | The uninstall SQL for both database types; it drops the log table |
| `script.php` | The plugin installer script: creates the log table in the syntax of the site's own database, adds the columns later builds need, and adds the scheduler task on install, update and postflight |
| `language/` | en-GB, ar-EG and ar-AA |

## The HikaShop bridge

| Path | What it holds |
|---|---|
| `whats360.php` | The entry point |
| `services/provider.php` | Registers the extension class |
| `whats360.xml` | The manifest, group `hikashop`, namespace `Whats360\Plugin\HikaShop\Whats360` |
| `src/Extension/Whats360.php` | The HikaShop listeners, the status-to-event map, the order row read, and the dispatch of `onWhats360OrderAlert` |
| `language/en-GB/` | The bridge's language file |

The bridge holds no settings of its own: every switch, template and credential lives in the system plugin.

## The component

| Path | What it holds |
|---|---|
| `notivane.xml` | The manifest, element `com_notivane`, version 1.1.3 |
| `admin/notivane.php`, `admin/services/provider.php` | Entry point and provider |
| `admin/src/Extension/NotivaneComponent.php` | The component class |
| `admin/src/Controller/DisplayController.php` | The default controller |
| `admin/src/Model/LogsModel.php` | Reads the log table, newest first, with the status filter |
| `admin/src/View/Logs/HtmlView.php`, `admin/tmpl/logs/default.php` | The screen |
| `admin/language/en-GB/` | The component's language files |

## The database

One table, `#__notivane_order_alerts_log`, created by the system plugin's installer script and dropped by its uninstall SQL:

| Column | Holds |
|---|---|
| `id` | The row id |
| `created` | When the attempt was made |
| `event` | `order_created`, `order_confirmed`, `order_shipped`, `order_delivered`, `order_cancelled` or `order_refunded` |
| `order_id` | The shop's order id |
| `recipient` | The number the message went to |
| `status` | `sent`, `failed` or `skipped` |
| `http_code` | The HTTP code the service answered |
| `message` | The text that was sent |
| `reason` | Why nothing was sent, or which placeholders were empty |
| `response` | The service's answer, with every secret removed |
| `customer_name` | The name the row was written with, so a retry sends the same one |
| `attempts` | How many times the row has been tried |
| `next_try` | When the automatic retry may try it again |

## The scheduler task

The automatic retry runs as a Joomla scheduler task, type `plg_system_whats360.retry`. It is added on install, on update and in postflight, and it is removed on uninstall. It sends only transport and server failures again (no answer, a timeout, a 5xx), three attempts at most, rows from the last 24 hours, one pass at a time, and nothing at all when its switch is off.

## Requirements

Joomla 5 or 6, PHP 8.1 or later, and a HikaShop store. What was tested, and what was not, is in [../COMPATIBILITY.md](../COMPATIBILITY.md).

## What is not in this repository

- The built package ZIP, and the release assets that go with it. They are attached to the GitHub Release of each version; see [../releases/README.md](../releases/README.md).
- Anything from a real shop: no order data, no customer names, no numbers, no tokens.
