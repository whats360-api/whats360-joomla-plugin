# The update file

The project publishes one update file, at a fixed address. The package does not carry a copy of it: the package manifest declares that address, and that is the file Joomla's own updater reads.

## The address the package declares

The package manifest declares an update server:

```
<updateservers>
  <server type="extension" priority="1" name="Whats360 Order Alerts">
    https://whats360-api.github.io/notivane-order-alerts/updates.xml
  </server>
</updateservers>
```

That address is served by GitHub Pages from the `notivane-order-alerts` repository.

## What that address serves today

It announces **1.5.23**, with a download address of `pkg_whats360_order_alerts-1.5.23.zip`, element `pkg_whats360_order_alerts`, type `package`, `client` `site` and `targetplatform` `[56]\.[0-9]+`. An installed site on Joomla 5 or 6 is therefore offered 1.5.23 by Joomla's own updater.

It did not always say this. Until the feed was corrected it announced 1.5.15, and an installed site was not offered 1.5.23 at all. The correction was made so that the address Joomla reads names the same build the package ships with.

## The copy the package used to carry

Until this change, `src/updates.xml` was also shipped inside the package ZIP, so one build carried two update files that were meant to say the same thing. The package manifest never declared that file, and a file the manifest does not declare is one of the things the Joomla Extensions Directory checker flags: it never installs, it only sits in the archive.

It was removed from `src/`, so the build no longer ships it, and the address the manifest declares is the only update file. The 1.5.23 package attached to the v1.5.23 release was built before that removal and still contains it; the rebuilt 1.5.23 package does not.

`tools/build-package.py` fails on a package that carries a file its manifests do not declare, so the copy cannot come back unnoticed.

## How to check it yourself

```
curl https://whats360-api.github.io/notivane-order-alerts/updates.xml
```

Read the `<version>` element and the `downloadurl`. Both must name the version you mean to offer.
