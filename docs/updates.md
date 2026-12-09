# The update files

The package carries one update file, and the project publishes another at a fixed address. They are different files, and today they say the same thing: both announce 1.5.23.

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

It announces **1.5.23**, with a download address of `pkg_whats360_order_alerts-1.5.23.zip`, element `pkg_whats360_order_alerts` and `targetplatform` `[56]\.[0-9]+`. That matches the copy inside the package: same version, same address, same platform range. An installed site on Joomla 5 or 6 is therefore offered 1.5.23 by Joomla's own updater.

It did not always say this. Until the feed was corrected it announced 1.5.15, and an installed site was not offered 1.5.23 at all. The correction was made so that the address Joomla reads names the same build the package ships with.

## How to check it yourself

```
curl https://whats360-api.github.io/notivane-order-alerts/updates.xml
```

Read the `<version>` element and the `downloadurl`. Both must name the version you mean to offer.
