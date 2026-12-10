# Release and update process

This process binds every future release of the Joomla package. It exists so that this repository stays the official public record of the package: what each version is, when it shipped, what changed, and what it needs.

From this point on, the publishing and update records live on GitHub as well. `CHANGELOG.md`, `RELEASE_HISTORY.md` and the GitHub Releases in this repository are the official record going forward, kept current with every release; the Joomla Extensions Directory listing and the publishing record are sources, not the record of last resort.

## When a new version ships

1. **Detect the new version.** A new build is announced by the build side. Do not start from a version number alone; wait for the build and its record.
2. **Review its publishing record.** Read the record for that version: number, date, what was uploaded, what was tested, what was found and fixed.
3. **Extract public changes only.** Take what a customer may see: features, fixes, compatibility, upgrade requirements. Leave out internal notes, credentials, account details, internal links and anything not cleared for publication.
4. **Update `CHANGELOG.md`.** Add a new entry at the top. Never rewrite an old entry to hide a later change; correct a fact only when it was wrong, and say so.
5. **Update `RELEASE_HISTORY.md`.** Add a row: version, release date, update type, status, release files. Newest first.
6. **Update `README.md`** when public information changed: requirements, tab list, version table.
7. **Update the user guides** (`USER_GUIDE.md`, `SETTINGS.md`, `docs/ui-reference.md`) when the UI or a feature changed. A tab or a setting that does not exist in the shipped build is never documented.
8. **Update `COMPATIBILITY.md`** from the tests actually run, and mark anything untested as Needs Verification rather than assumed.
9. **Build the package and check it against its manifests.** Run `python3 tools/build-package.py build`. It builds the package ZIP from `src/` into `build/`, then opens what it built, reads the package manifest and the manifest inside each extension archive, and stops with the path of anything undeclared or missing. A build that does not pass this check is not a release file. The command prints the file name, the size and the SHA-256 of the ZIP it accepted; those are the numbers the record carries.
10. **Create a new GitHub Release**, tagged `v<version>`, with the release notes taken from the changelog entry.
11. **Attach the approved release file.** Attach the package ZIP only when that version is cleared for public release.
12. **Review the documentation after publishing.** Open the published repository and read the changed files as a customer would.
13. **Confirm there is no conflict** between the documentation and the actual version: version numbers, tab names, setting names, defaults, dates.

## What does not trigger an update

Code changing is not a release. Distinguish an internal edit from a user-facing change. If a build changes nothing a customer sees, it gets no changelog entry, no release and no new version number.

## Never

- Never invent a version, a date, a feature or a test result.
- Never edit an old release to look better. Add a new one.
- Never ship a file the package manifest does not declare. The Joomla Extensions Directory checker flags one, and the installer never uses it. `tools/build-package.py` refuses it; see [package-files.md](package-files.md).
- Never attach a file that is not cleared for public release.
- Never publish a token, a key, a password, customer data or an internal link.
- Never force-push or rewrite this repository's history; the record is append-only.

## Git tags and versioning

- Semantic Versioning: MAJOR.MINOR.PATCH. A MAJOR change breaks settings or data; a MINOR adds features without breaking; a PATCH fixes.
- Every official version gets a tag `v<version>`, for example `v1.2.7`, and a GitHub Release with that tag.
- The version in the package manifest, the version in the plugin manifest, the changelog entry and the tag all carry the same number.

## Update manifest

The package manifest points Joomla at the package's update server. When a new version ships, the update manifest it serves carries the new version and the download address of the new package, and this repository's release for that version carries the same file.
