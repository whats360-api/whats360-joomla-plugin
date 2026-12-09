# The update files

The package carries one update file, and the project publishes another at a fixed address. They are different files and today they do not say the same thing.

## The file inside the package

`src/updates.xml` is shipped in the package ZIP. For 1.5.23 it announces:

- element `pkg_whats360_order_alerts`, type `package`;
- version `1.5.23`;
- a download address of `https://whats360-api.github.io/notivane-order-alerts/pkg_whats360_order_alerts-1.5.23.zip`;
- `targetplatform` `[56]\.[0-9]+`, which is Joomla 5 and 6.

## The address the package declares

The package manifest declares an update server:

```
<updateservers>
  <server type="extension" priority="1" name="Whats360 Order Alerts">
    https://whats360-api.github.io/notivane-order-alerts/updates.xml
  </server>
</updateservers>
```

That address is served by GitHub Pages from the `notivane-order-alerts` repository. It is the file Joomla's own updater reads when it looks for a newer version.

## What that address serves today

It still announces **1.5.15**, with a download address of `pkg_whats360_order_alerts-1.5.15.zip`. So an installed site is not offered 1.5.23 by Joomla's updater yet, even though the release exists and the package's own copy of `updates.xml` names 1.5.23.

That is a decision, not an accident: pointing the live update address at a pre-release build would move every installed site onto a build that is still in its acceptance checks. Changing it is a separate decision, and nothing in this repository changes it.

## How to check it yourself

```
curl https://whats360-api.github.io/notivane-order-alerts/updates.xml
```

Read the `<version>` element and the `downloadurl`. Both must name the version you mean to offer.
