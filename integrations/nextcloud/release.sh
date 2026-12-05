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
# The store's image proxy (usercontent.apps.nextcloud.com) fetches an image per
# URL once and never again after it succeeded. A screenshot changed under a file
# name the public repo ever had would stay old in the store, so a new picture
# needs a new file name. Each screenshot must exist here and, where the public
# repo had its name before, with the same content in every commit.
screenshots_path="integrations/nextcloud/screenshots"
for name in $(sed -n 's:.*<screenshot>.*/screenshots/\([^<?]*\)</screenshot>.*:\1:p' "$here/$app/appinfo/info.xml"); do
  file="$here/screenshots/$name"
  if [ ! -f "$file" ]; then
    echo "Screenshot listed in appinfo/info.xml is missing: $file" >&2
    exit 1
  fi
  if [ -d "$repo/.git" ]; then
    blob="$(git hash-object "$file")"
    for old in $(git -C "$repo" log --all --no-abbrev --raw --format= -- "$screenshots_path/$name" | awk '{ print $4 }' | sort -u); do
      [ "$old" = "$blob" ] && continue
      case "$old" in *[!0]*) ;; *) continue ;; esac # all zeros: deleted in that commit
      echo "Screenshot $name differs from a version the public repo had before." >&2
      echo "The store's image proxy keeps the old picture under that URL; give the new one a new file name." >&2
      exit 1
    done
  fi
done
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
