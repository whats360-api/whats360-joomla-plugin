#!/usr/bin/env python3
"""Build the Joomla package ZIP from src/ and check it against its manifests.

Two subcommands:

  build   Build the package ZIP from src/ into build/, then verify it.
  verify  Check an existing ZIP: every file inside it must be declared by the
          package manifest or by the manifest of the extension archive it sits
          in, and every file a manifest declares must be inside it.

A file the manifest does not declare is what the Joomla Extensions Directory
checker flags, and the installer never uses it, so `verify` fails on one and
`build` fails with it. `verify` also runs on a ZIP that was not built here, so
a published package can be checked after the fact.

Usage:
  python3 tools/build-package.py build [--out DIR]
  python3 tools/build-package.py verify PATH.zip

Exit status is 0 when the ZIP is clean and 1 when it is not, so a release
process can stop on it.
"""

import argparse
import hashlib
import os
import sys
import zipfile
import xml.etree.ElementTree as ET

SRC = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "src")

# Files Joomla itself puts in a package or an extension without the manifest
# naming them. The package manifest cannot declare itself, and license.txt is
# the licence the <license> element points at.
CONVENTIONAL = {"license.txt", "LICENSE.txt"}


class Manifest:
    """What one manifest declares, as paths relative to the archive root."""

    def __init__(self, xml_bytes, name):
        self.name = name
        root = ET.fromstring(xml_bytes)
        self.root = root
        self.files = set()  # exact paths
        self.dirs = set()  # directories, every file under them is declared
        self.declared_order = []  # every declared path, in manifest order
        self.kind = root.tag
        self.type = root.get("type", "")

        # A manifest is inside its own archive.
        self._add_file(name)

        parent = {child: el for el in root.iter() for child in el}

        def context_folder(el):
            """The folder attribute of the nearest ancestor that carries one.

            A package manifest puts it on <files folder="packages">, an
            extension manifest on <files folder="admin">; the entry itself
            names only the file.
            """
            node = parent.get(el)
            while node is not None:
                if node.get("folder"):
                    return node.get("folder")
                node = parent.get(node)
            return ""

        for el in root.iter():
            if el is root:
                continue
            tag = el.tag
            text = (el.text or "").strip()
            folder = context_folder(el)

            if tag == "scriptfile" and text:
                self._add_file(text)
            elif tag in ("filename", "language") and text:
                self._add_file(self._join(folder, text))
            elif tag == "file" and text:
                # <file> in a package manifest names an extension archive
                # inside its folder; <file> under <sql> names a SQL file
                # relative to the extension root.
                if parent.get(el) is not None and parent[el].tag == "sql":
                    self._add_file(text)
                else:
                    self._add_file(self._join(folder, text))
            elif tag == "folder" and text:
                self.dirs.add(self._join(folder, text).rstrip("/"))

        # The extension archives the manifest declares, in the order it
        # declares them: the package ships them in that order too, and each one
        # gets the same check as the package around it.
        self.archives = [
            f for f in self.declared_order if f.lower().endswith(".zip")
        ]

    def _add_file(self, path):
        self.files.add(path)
        if path not in self.declared_order:
            self.declared_order.append(path)

    @staticmethod
    def _join(folder, text):
        text = text.lstrip("/")
        if folder:
            return folder.strip("/") + "/" + text
        return text

    def version(self):
        el = self.root.find("version")
        return (el.text or "").strip() if el is not None else ""

    def creation_date(self):
        el = self.root.find("creationDate")
        return (el.text or "").strip() if el is not None else ""

    def declares(self, path):
        if path in self.files or path in CONVENTIONAL:
            return True
        return any(path == d or path.startswith(d + "/") for d in self.dirs)


def check_archive(zf, label, problems):
    """Check one archive against its own manifest. Returns the manifest."""
    names = [n for n in zf.namelist() if not n.endswith("/")]

    # The manifest is the XML at the root whose element is <extension>. Any
    # other XML at the root is just a file, and has to be declared like one.
    candidates = []
    for n in names:
        if n.count("/") or not n.lower().endswith(".xml"):
            continue
        try:
            if ET.fromstring(zf.read(n)).tag == "extension":
                candidates.append(n)
        except ET.ParseError:
            continue
    if not candidates:
        problems.append(f"{label}: no <extension> manifest at the archive root")
        return None
    if len(candidates) > 1:
        problems.append(
            f"{label}: more than one <extension> manifest at the root: "
            + ", ".join(sorted(candidates))
        )
    name = sorted(candidates)[0]
    manifest = Manifest(zf.read(name), name)

    for path in sorted(names):
        if not manifest.declares(path):
            problems.append(
                f"{label}: UNDECLARED {path} (the manifest does not name it)"
            )
    for path in sorted(manifest.files):
        if path not in names:
            problems.append(
                f"{label}: DECLARED BUT MISSING {path} (the manifest names it)"
            )

    # An archive the manifest declares and that lives in this archive gets the
    # same check, so a stray file inside a plugin archive is caught too.
    for archive in manifest.archives:
        if archive not in names:
            continue
        import io
        inner = zipfile.ZipFile(io.BytesIO(zf.read(archive)))
        check_archive(inner, f"{label} > {archive}", problems)

    return manifest


def verify(path):
    problems = []
    with zipfile.ZipFile(path) as zf:
        manifest = check_archive(zf, os.path.basename(path), problems)

    if manifest is not None and manifest.type != "package":
        problems.append(
            f"{os.path.basename(path)}: the root manifest is type "
            f"'{manifest.type}', not 'package'"
        )

    if problems:
        print(f"FAIL {path}")
        for problem in problems:
            print("  " + problem)
        return 1

    print(f"OK   {path}")
    print(f"     every file inside is declared by its manifest, and every")
    print(f"     declared file is inside")
    return 0


def source_date(manifest):
    """The ZIP timestamp the build writes: the manifest's creationDate."""
    raw = manifest.creation_date()
    try:
        year, month, day = (int(part) for part in raw.split("-"))
        return (year, month, day, 0, 0, 0)
    except ValueError:
        return (1980, 1, 1, 0, 0, 0)


def add_file(zf, arcname, data, date_time):
    info = zipfile.ZipInfo(arcname, date_time=date_time)
    info.create_system = 3  # Unix, as the published archives are
    info.external_attr = 0o644 << 16
    info.compress_type = zipfile.ZIP_DEFLATED
    zf.writestr(info, data)


def tree_files(tree):
    """Every file under tree, as sorted paths relative to it."""
    found = []
    for root, _dirs, files in os.walk(tree):
        for name in files:
            full = os.path.join(root, name)
            found.append(os.path.relpath(full, tree).replace(os.sep, "/"))
    return sorted(found)


def build(out_dir):
    manifest_path = os.path.join(SRC, "pkg_whats360_order_alerts.xml")
    with open(manifest_path, "rb") as fh:
        manifest = Manifest(fh.read(), os.path.basename(manifest_path))

    version = manifest.version()
    if not version:
        print("FAIL the package manifest carries no <version>")
        return 1

    date_time = source_date(manifest)
    os.makedirs(out_dir, exist_ok=True)
    archive = os.path.join(out_dir, f"pkg_whats360_order_alerts-{version}.zip")

    # The extension trees become the archives the manifest declares.
    trees = {}
    for name in sorted(os.listdir(SRC)):
        full = os.path.join(SRC, name)
        if os.path.isdir(full):
            trees[name] = full

    built = {}
    for declared in manifest.archives:
        base = os.path.basename(declared)
        tree_name = base
        for suffix in (".zip",):
            tree_name = tree_name[: -len(suffix)]
        # com_notivane-1.1.3.zip and plg_system_whats360-1.5.23.zip name the
        # tree before their own version number.
        parts = tree_name.rsplit("-", 1)
        if len(parts) == 2 and parts[1].replace(".", "").isdigit():
            tree_name = parts[0]
        if tree_name not in trees:
            print(f"FAIL {declared}: no tree src/{tree_name} to build it from")
            return 1
        import io
        buffer = io.BytesIO()
        with zipfile.ZipFile(buffer, "w", zipfile.ZIP_DEFLATED) as inner:
            for rel in tree_files(trees[tree_name]):
                with open(os.path.join(trees[tree_name], rel), "rb") as fh:
                    add_file(inner, rel, fh.read(), date_time)
        built[declared] = buffer.getvalue()
        print(f"     built {declared} from src/{tree_name} "
              f"({len(tree_files(trees[tree_name]))} files)")

    # Everything at the root of src/ that is not one of those trees ships as
    # it stands: that is where a file the manifest does not declare gets in,
    # and verify below is what refuses it. A file the manifest declares but
    # that sits in a folder of src/ (a language file, say) ships too.
    root_files = {
        name for name in os.listdir(SRC)
        if os.path.isfile(os.path.join(SRC, name))
    }
    for declared in manifest.files:
        if declared.lower().endswith(".zip") or declared == manifest.name:
            continue
        if os.path.isfile(os.path.join(SRC, declared)):
            root_files.add(declared)

    # The published packages put the manifest first, then the installer
    # script, the licence, the other root files and the three archives, so a
    # rebuild differs from the previous one only in what actually changed.
    order = [os.path.basename(manifest_path)]
    for first in ("script.php", "license.txt"):
        if first in root_files:
            order.append(first)
    order += sorted(root_files - set(order))

    with zipfile.ZipFile(archive, "w", zipfile.ZIP_DEFLATED) as zf:
        for name in order:
            with open(os.path.join(SRC, name), "rb") as fh:
                add_file(zf, name, fh.read(), date_time)
        for declared, data in built.items():
            add_file(zf, declared, data, date_time)

    with open(archive, "rb") as fh:
        data = fh.read()
    print(f"BUILT {archive}")
    print(f"      {len(data)} bytes")
    print(f"      sha256 {hashlib.sha256(data).hexdigest()}")

    return verify(archive)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    sub = parser.add_subparsers(dest="command", required=True)
    build_parser = sub.add_parser("build", help="build from src/ and verify")
    build_parser.add_argument("--out", default=os.path.join(
        os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "build"))
    verify_parser = sub.add_parser("verify", help="check an existing ZIP")
    verify_parser.add_argument("path")

    args = parser.parse_args()
    if args.command == "build":
        return build(args.out)
    return verify(args.path)


if __name__ == "__main__":
    sys.exit(main())
