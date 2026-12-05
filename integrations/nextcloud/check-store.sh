#!/usr/bin/env bash
# End-to-end check of what every Nextcloud instance sees: read the app's newest
# release from the store API, download the archive from the URL registered
# there and verify it against the store's signature and certificate. Run it
# after each push to the public repo.
#
#   ./check-store.sh [platform version, default 35.0.0]
set -euo pipefail

platform="${1:-35.0.0}"
app="briefing"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT

curl -fsS -m 120 -o "$tmp/apps.json" "https://apps.nextcloud.com/api/v1/platform/$platform/apps.json"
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
exit $status
