#!/usr/bin/env bash
# Pack and sign a NEW version of the Nextcloud app for the app store
# (apps.nextcloud.com). Each version is packed and signed exactly once: the
# store keeps the signature of the archive it was given, so a rebuilt archive
# (other timestamps, other gzip bytes) under the same URL fails on every
# instance with "App with id briefing has invalid signature".
#
# Output: dist/briefing-<version>.tar.gz with the single top folder `briefing/`
# and dist/briefing-<version>.tar.gz.sig, the base64 signature to paste into the
# store's release form. Refuses a version that is already packed here or in the
# public checkout. See README.md.
#
# Key: $BRIEFING_NEXTCLOUD_KEY, default ~/.nextcloud/certificates/briefing.key
# Public checkout: $BRIEFING_PUBLIC_REPO, default ~/work/github-briefing
set -euo pipefail

here="$(cd "$(dirname "$0")" && pwd)"
app="briefing"
key="${BRIEFING_NEXTCLOUD_KEY:-$HOME/.nextcloud/certificates/$app.key}"
repo="${BRIEFING_PUBLIC_REPO:-$HOME/work/github-briefing}"

version="$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$here/$app/appinfo/info.xml" | head -1)"
if [ -z "$version" ]; then
  echo "No <version> in appinfo/info.xml" >&2
  exit 1
fi

tarball="$here/dist/$app-$version.tar.gz"
published="$repo/integrations/nextcloud/releases/$app-$version.tar.gz"
for f in "$tarball" "$published"; do
  if [ -e "$f" ]; then
    echo "$app $version is already packed and signed: $f" >&2
    echo "A released archive is never rebuilt. Raise <version> in appinfo/info.xml for a new release." >&2
    exit 1
  fi
done

if ! grep -q "^## $version\$" "$here/$app/CHANGELOG.md"; then
  echo "CHANGELOG.md has no heading '## $version' (the store requires it)" >&2
  exit 1
fi
# The store's image proxy (usercontent.apps.nextcloud.com) keeps an image per
# URL for good, also a "File not found". Only a new URL shows a new screenshot,
# so every release carries its version in the screenshot URLs.
stale="$(grep '<screenshot>' "$here/$app/appinfo/info.xml" | grep -v "?v=$version</screenshot>" || true)"
if [ -n "$stale" ]; then
  echo "Screenshot URLs without ?v=$version in appinfo/info.xml:" >&2
  echo "$stale" >&2
  exit 1
fi
if [ ! -f "$key" ]; then
  echo "Private key not found: $key (set BRIEFING_NEXTCLOUD_KEY)" >&2
  exit 1
fi

mkdir -p "$here/dist"
# COPYFILE_DISABLE keeps macOS tar from adding ._* resource-fork files
COPYFILE_DISABLE=1 tar -C "$here" -czf "$tarball" \
  --exclude '.DS_Store' --exclude '.git' --exclude '*.orig' \
  "$app"

openssl dgst -sha512 -sign "$key" "$tarball" | openssl base64 -A > "$tarball.sig"
"$here/verify.sh" "$tarball" >/dev/null

echo "Archive:   $tarball"
echo "Version:   $version"
echo "Signature: $tarball.sig (verified against briefing.crt)"
