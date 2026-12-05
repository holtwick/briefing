#!/usr/bin/env bash
# Check archives against their signature (<archive>.sig, base64) with the app's
# public certificate briefing.crt, the way Nextcloud does on install
# (SHA-512, RSA). Exits non-zero if any archive fails or has no signature.
#
#   ./verify.sh dist/briefing-1.0.1.tar.gz [more archives...]
set -euo pipefail

here="$(cd "$(dirname "$0")" && pwd)"
cert="$here/briefing.crt"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT

openssl x509 -in "$cert" -pubkey -noout > "$tmp/pub.pem"

status=0
for archive in "$@"; do
  if [ ! -f "$archive.sig" ]; then
    echo "MISSING  $archive (no $archive.sig)" >&2
    status=1
    continue
  fi
  openssl base64 -d -A -in "$archive.sig" > "$tmp/sig.bin"
  if openssl dgst -sha512 -verify "$tmp/pub.pem" -signature "$tmp/sig.bin" "$archive" >/dev/null 2>&1; then
    echo "OK       $archive"
  else
    echo "INVALID  $archive (signature does not match the archive)" >&2
    status=1
  fi
done
exit $status
