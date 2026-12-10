# Contributing

This repository is the official public record of Whats360 Order Alerts for Joomla: the source of the package, its documentation, its changelog and its release history. Changes are welcome when they keep that record accurate.

## Before you open a change

- **A bug in a released build**: open an issue with the version, the Joomla version, the HikaShop version, what you expected and what happened. Include the log row's status, HTTP code and reason if the message did not arrive. Never paste a token, a webhook address, a phone number or a customer's name.
- **A security problem**: do not open a public issue. Follow [SECURITY.md](SECURITY.md).
- **A documentation error**: say which file and which sentence, and what the correct fact is. A claim about a version, a hash, a size or a test result needs its source.

## Rules this repository keeps

These come from [docs/release-process.md](docs/release-process.md) and they are not negotiable:

- Never invent a version, a date, a feature or a test result.
- Never rewrite an old entry to look better. Add a new one; correct a fact only when it was wrong, and say so in the same entry.
- Never commit a token, a key, a password, a webhook secret, a customer name, a phone number or an order log. The only number in this repository is the public support number.
- Never commit a built ZIP. Release files belong on the GitHub Release of their version.
- Never force-push or rewrite the history of this repository.

## Working on the source

- The package source is in `src/`. The package manifest, the package script and the three extension trees are exactly what ships. A file in `src/` that the manifest does not declare is a defect, not a harmless extra: `tools/build-package.py` fails on one.
- Change a tree, then rebuild that archive; the manifest declares each archive by file name, so the name must match the version.
- Every PHP file opens with the full GPL notice and `SPDX-License-Identifier: GPL-2.0-or-later`. Keep it.
- Language strings go into en-GB, ar-EG and ar-AA together. A key the code asks for and a language file does not carry is a defect.
- Nothing in the send path may print, store or return a secret. The token, the HookURL secret and the Gemini key are stripped from anything the plugin keeps.
- Check that the plugin still never changes an order, a price or a status.

## Commits and versions

- Version numbers follow Semantic Versioning: MAJOR breaks settings or data, MINOR adds features, PATCH fixes.
- A version number appears in the package manifest, both plugin manifests, the changelog entry, the release-history row, the update file the project publishes and the tag `v<version>`. They carry the same number.
- Every official version gets a tag and a GitHub Release. A release file is attached only when that version is cleared for public release.

## Licence

The package is licensed under the GNU General Public License version 2 or later. By contributing you agree that your contribution is licensed under the same terms.
