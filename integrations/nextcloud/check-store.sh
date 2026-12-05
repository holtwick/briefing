#!/usr/bin/env bash
# End-to-end check of what every Nextcloud instance sees: read the app's
# releases from the store API, download each archive from the URL registered
# there and verify it against the store's signature and certificate. Then check
# that the version in appinfo/info.xml is among them, and that the store's image
# proxy delivers every screenshot as an image. Run it after each push to the
# public repo, and after registering a release in the store.
#
#   ./check-store.sh [platform version, default 35.0.0]
set -euo pipefail

here="$(cd "$(dirname "$0")" && pwd)"
platform="${1:-35.0.0}"
app="briefing"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT

local_version="$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' "$here/$app/appinfo/info.xml" | head -1)"

curl -fsS -m 120 -D "$tmp/headers" -o "$tmp/apps.json" "https://apps.nextcloud.com/api/v1/platform/$platform/apps.json"
jq -e --arg id "$app" '.[] | select(.id == $id)' "$tmp/apps.json" > "$tmp/app.json" || {
  echo "App $app not listed for Nextcloud $platform" >&2
  exit 1
}

jq -r '.certificate' "$tmp/app.json" > "$tmp/cert.pem"
openssl x509 -in "$tmp/cert.pem" -pubkey -noout > "$tmp/pub.pem"

status=0
while IFS=$'\t' read -r version url signature; do
  printf '%s' "$signature" | openssl base64 -d -A > "$tmp/sig.bin"
  if ! curl -fsSL -m 60 -o "$tmp/archive.tar.gz" "$url"; then
    echo "FAIL  $version: download failed: $url" >&2
    status=1
  elif openssl dgst -sha512 -verify "$tmp/pub.pem" -signature "$tmp/sig.bin" "$tmp/archive.tar.gz" >/dev/null 2>&1; then
    echo "OK    $version: $url"
  else
    echo "FAIL  $version: signature does not match $url" >&2
    status=1
  fi
done < <(jq -r '.releases[] | [.version, .download, .signature] | @tsv' "$tmp/app.json")

# The platform list lags behind the store by a while after a new release.
if jq -e --arg v "$local_version" '.releases | any(.version == $v)' "$tmp/app.json" >/dev/null; then
  echo "OK    $local_version from info.xml is in the store"
else
  modified="$(sed -n 's/^last-modified: *//Ip' "$tmp/headers" | tr -d '\r')"
  echo "FAIL  $local_version from info.xml is not in the store list for $platform (list from ${modified:-unknown}); not registered yet, or the store has not regenerated the list" >&2
  status=1
fi

# Screenshots as the store page shows them, through its image proxy. It answers
# "File not found" until its sync job has fetched a new URL.
while read -r shot; do
  [ -n "$shot" ] || continue
  if curl -fsS -m 60 -o "$tmp/shot" "$shot" && file -b "$tmp/shot" | grep -q 'image data'; then
    echo "OK    screenshot $(printf '%s' "${shot##*/}" | tr '_-' '/+' | openssl base64 -d -A 2>/dev/null || echo "$shot")"
  else
    echo "FAIL  screenshot not delivered as an image: $shot" >&2
    status=1
  fi
done < <(jq -r '.screenshots[]?.url' "$tmp/app.json")

exit $status
