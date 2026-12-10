# What is inside the package ZIP

The built package `pkg_whats360_order_alerts-1.5.23.zip` (162,824 bytes) holds seven entries, with the package manifest first:

| Entry | What it is |
|---|---|
| `pkg_whats360_order_alerts.xml` | The package manifest: name, packagename, version, the installer script, the three extension archives, the package language file and the update server |
| `script.php` | The package installer script |
| `license.txt` | The GNU GPL version 2 or later, in full |
| `language/en-GB.pkg_whats360_order_alerts.sys.ini` | The package's own language file, at the path the manifest declares |
| `packages/plg_system_whats360-1.5.23.zip` | The system plugin |
| `packages/plg_hikashop_whats360-1.5.23.zip` | The HikaShop bridge |
| `packages/com_notivane-1.1.3.zip` | The component |

The package carries no `updates.xml`: the update feed is external, and the package manifest declares it under `<updateservers>` as https://whats360-api.github.io/notivane-order-alerts/updates.xml; see [updates.md](updates.md).

The three archives are the trees in [`src/`](../src/). The package manifest declares them by name, so a build that changes a tree must rebuild that archive and keep the name in the manifest.

## The package script

`src/script.php` is the package's installer script. It runs on install and on update and does not touch the site's own tables.

## The system plugin's installer script

`src/plg_system_whats360/script.php` is a different file, and it does the work:

- creates `#__notivane_order_alerts_log` in the syntax of the database the site runs on: `SERIAL` and `CREATE INDEX IF NOT EXISTS` on anything that is not MySQL, `AUTO_INCREMENT`, `UNSIGNED` and a `KEY` clause on MySQL;
- adds the columns later builds need (`attempts`, `next_try`, `customer_name`) to an existing table without losing a row;
- adds the scheduler task `plg_system_whats360.retry` from `install()`, `update()` and `postflight()`, and adds nothing when a task of that type is already there;
- reports a failure to create the table instead of stopping the installation.

## The uninstall SQL

`src/plg_system_whats360/sql/uninstall.mysql.utf8.sql` and `uninstall.pgsql.utf8.sql` both drop the log table. They are declared in the plugin manifest, so removing the plugin removes its table on either database.

## Version numbers inside one package

Three numbers appear in one build and they are not all the same:

- the package, and both plugins, carry the package version (1.5.23);
- the component carries its own version (1.1.3).

The component's number moves only when the component itself changes, so a package version and the component version can differ. Both are listed in [../README.md](../README.md) for the current build.
