# Briefing for Nextcloud (app `briefing`)

Briefing video rooms in Nextcloud: an entry in the app menu lists one's rooms and those shared with one's groups.

- **Create a room** with a name, optionally shared with one of one's groups, moderated by default, as video call or chat, optionally quantum-safe (extra encryption of audio and video, current browsers only).
- **The owner** opens a moderated room as moderator and copies the link for guests; **group members** see the room in their list and join as participants.
- **Service**: Administration settings > Briefing (own section, `Settings\AdminSection`). Three services as cards: Standard `https://brie.fi/ng/`, Group calls `https://group.brie.fi/ng/` (every room through a media server, `GROUP_INSTANCE`) and an own installation, whose URL may be typed without `https://` or the trailing slash. The admin picks the default for new rooms and whether users pick the service per room (default yes); the room form then shows the same cards. Each room stores its service key (column `service`, since 1.1.0), never the URL, so changing the default does not move it; rooms from before 1.1.0 have none and follow the default. App config: `service`, `instance` (the own URL; up to 1.0.1 the one instance of all rooms, read by `Services::defaultOf()` so the old setting is kept), `choice`. Logic in `lib/Service/Services.php`.
- **Room color**: in the same section, the accent color the links carry as `?color=` (see the link format in [../README.md](../README.md#link-format)): Nextcloud's theme color (default; `OCP\Defaults::getColorPrimary()`, else the theming app's `primary_color`, else Nextcloud's blue `#00679e`), an own color, or none (Briefing's blue). App config `color`: '' / `#rrggbb` / `none`. Needs Briefing's `themes` plugin on the instance; others ignore it.
- Rooms of a deleted user are deleted with them.

The app stores per room only name, owner, group, service and the link parts (room name, secret, moderator key), and talks to no Briefing server; the link opens in the user's browser. Links carry `?ref=nextcloud`, so Briefing's statistics can count joins through Nextcloud per day, and by default `&color=` with Nextcloud's theme color. How and why: [../README.md](../README.md).

## Install

Copy the folder `briefing/` to `<nextcloud>/apps/briefing` (or `custom_apps/`), then `occ app:enable briefing`. Requires Nextcloud 30-35, PHP 8.1+ with `openssl`. No build step: plain PHP templates, one small script and a stylesheet.

## App store release

Published on [apps.nextcloud.com](https://apps.nextcloud.com) as app id `briefing` ([developer docs](https://nextcloudappstore.readthedocs.io/en/latest/developer.html)). Certificate and key live outside the repo in `~/.nextcloud/certificates/briefing.{key,crt}`; the key signs every release and cannot be replaced without revoking the certificate.

**A released archive is never rebuilt.** The store keeps the signature of the archive it got and every instance downloads that archive from the registered URL; a repacked one (other timestamps, other gzip bytes, same content) fails everywhere with "App with id briefing has invalid signature". That happened to 1.0.1: each `publish.sh` run until 2026-11-27 repacked and re-signed it into the public repo; the archive the store signed was restored from git history (commit `58acce1` of holtwick/briefing).

1. Raise `<version>` in `briefing/appinfo/info.xml` and add the matching `## <version>` section to `briefing/CHANGELOG.md` (Keep a Changelog; the store reads it). Keep `<nextcloud max-version>` at the newest Nextcloud the app was tried on (see "New Nextcloud version").
2. `pnpm briefing:integrations:publish` (`../publish.sh`) copies `integrations/` into the public checkout of holtwick/briefing (`BRIEFING_PUBLIC_REPO`, default `~/work/github-briefing`), with the screenshots and without the screenshot tooling. Only if that checkout has no `nextcloud/releases/briefing-<version>.tar.gz` yet, it runs `./release.sh` once: it writes `dist/briefing-<version>.tar.gz` (single top folder `briefing/`, no `.git`) and its signature `.tar.gz.sig` (another key path: `BRIEFING_NEXTCLOUD_KEY`), checks it against `briefing.crt`, and refuses a version already packed in `dist/` or in the checkout. Archives already in `releases/` are never touched, and every one with a `.sig` must still match it, otherwise the script stops. So publishing Moodle or MCP changes leaves the Nextcloud release alone. It commits and pushes nothing.
3. In that checkout commit and push to `master`. Only once the push is through (the store fetches the screenshots when it reads the release), for a new version publish the archive as a GitHub release with the `gh release create` command the script printed: tag `nextcloud-v<version>` on `master`, asset `briefing-<version>.tar.gz` from `releases/`, `--latest=false` so that "Latest" on GitHub stays with Briefing's own `v*` releases. Then add the release at https://apps.nextcloud.com/developer/apps/releases/new with the download URL and signature the script printed (`https://github.com/holtwick/briefing/releases/download/nextcloud-v<version>/briefing-<version>.tar.gz`). The store page shows download counts only for GitHub release assets; for the raw.githubusercontent.com URLs of 1.0.0 to 1.1.1 it shows "not available". The archive under `releases/` stays in the public repo all the same: older store entries still point there, and `publish.sh` uses it to tell a released version from a new one.
4. `pnpm briefing:nextcloud:check [platform]` (`./check-store.sh`, default `35.0.0`) checks what every instance sees: it reads the releases from the store API, downloads each archive from the registered URL and verifies it against the store's signature and certificate, fails while the version from `info.xml` is missing there, and fetches every screenshot through the store's image proxy. Run it after every push to the public repo and after adding a release. The per-platform list the instances read lags behind the store: right after adding a release it still shows the previous one (its `last-modified` is in the error message), so run it again later.

**Screenshots are cached by URL for good, so a new picture gets a new file name.** The store shows them through its proxy `usercontent.apps.nextcloud.com` ([source](https://github.com/nextcloud/usercontent.apps.nextcloud.com)): a sync job reads the store's `apps.json` from time to time and downloads every screenshot URL it has not fetched yet into a cache keyed by the URL (base64url). A URL fetched once is never fetched again, a failed fetch is retried after 6 hours with a "Preview not available" image in the meantime, and a URL the job has not reached yet answers "File not found". Images over 2 MiB are refused. A screenshot replaced under the same file name therefore stays old in the store: 1.1.0 showed the old room list. 1.1.1 tried `?v=<version>` on every URL, which made all four show "File not found" until the next sync, the unchanged ones included; 1.1.2 went back to plain URLs and gave the two new pictures new names (`3-rooms.png`, `4-admin-settings.png`), so the unchanged ones keep their cached copy. `release.sh` refuses a screenshot whose file name the public repo ever had with other content. Right after a release a new screenshot shows "File not found" until the next sync run.

`briefing.crt` is the app's public certificate (the one the store holds); `./verify.sh <archive>...` checks archives against their `.sig` with it. Signatures exist from 1.0.1 on.

### Status (2026-11-17)

- [x] `info.xml` store-ready (SPDX license, author, bug tracker, Nextcloud 30-34, store description in English and German), validates against `info.xsd`.
- [x] App `CHANGELOG.md`, release script.
- [x] CSR (`CN=briefing`) submitted as pull request to nextcloud/app-certificate-requests.
- [x] Certificate received (PR merged 2026-11-05), saved as `~/.nextcloud/certificates/briefing.crt`.
- [x] App registered at https://apps.nextcloud.com/developer/apps/new.
- [x] Screenshots, see below (since 1.1.0 with a shot of the admin section).
- [x] 0.1.0 released with screenshots on about.brie.fi; the store showed none ("File not found" from its image cache `usercontent.apps.nextcloud.com`, which fetches screenshots only when it reads a release).
- [x] 1.0.0: screenshots and archive from raw.githubusercontent.com (via `publish.sh`), links to the project site with `?ref=nextcloud`.
- [x] 1.1.2 (2026-12-09): archive also as GitHub release `nextcloud-v1.1.2`, the same signed bytes; from then on every release goes that way, for the download count on the store page.
- [ ] Optional: `<repository>` once the source is public.
- [ ] Release 1.0.0: `pnpm briefing:integrations:publish`, push, add at releases/new; check the screenshots on https://apps.nextcloud.com/apps/briefing.

One-time setup, done once per app id: CSR (`CN=briefing`) as a pull request to [nextcloud/app-certificate-requests](https://github.com/nextcloud/app-certificate-requests), then register the app at https://apps.nextcloud.com/developer/apps/new with the returned certificate and the signature `echo -n "briefing" | openssl dgst -sha512 -sign ~/.nextcloud/certificates/briefing.key | openssl base64`.

### Screenshots

PNGs of 1600x900 in [screenshots/](screenshots/), outside `briefing/` so they stay out of the release archive:

- `1-hero.png`: title image in the look of Briefing's share previews, rendered from [hero.html](screenshots/hero.html) by `node screenshots/shot.cjs --hero`. The claim stands apart from the faces: the demo photos are under the Unsplash License, which needs no credit but forbids making the people shown appear to endorse anything - no quotes, no speech bubbles.
- `2-call.png` (and `2-call-moderator.png` with the people list): a moderated room with six demo participants. Start a dev server with the demo plugin (`APP__PLUGINS_ON=demo pnpm --filter @briefing/app test:e2e:server`), then `SWAP=02=09:Ingrid TAB=none node screenshots/shot.cjs` (without `TAB=none` the sidebar opens on the people list). The own camera is the demo photo `08` (Sophie), `SWAP` puts photo `09` in place of `02` for this shot only, since the two look alike. Rerender `1-hero.png` afterwards, it embeds `2-call.png`.
- `3-rooms.png` and `4-admin-settings.png`: the room list with the form for a new room, and the section Administration settings > Briefing. Both come from [nextcloud.cjs](screenshots/nextcloud.cjs), which drives a Nextcloud that has the app enabled and an admin who is a member of the groups Marketing and Education. `BASE=https://cloud.example.org node screenshots/nextcloud.cjs --login` opens a browser window for the login by hand and keeps the session in `/tmp/briefing-nextcloud-state.json` (another path: `STATE`). `--setup` then sets the admin setting to Standard with the service choice on and the theme color, deletes all rooms of that account, creates the two demo rooms and takes both shots; without an argument it only takes the shots. A retaken picture that should reach the store needs a new file name (see above): change it in the script and in `info.xml`. The viewport is 1472x828 at a device scale of 1600/1472, which gives 1600x900 without scaling afterwards (below about 1024 px Nextcloud switches to its mobile layout). Use a test instance, since `--setup` deletes rooms.

### New Nextcloud version

The store lists the app only up to `<nextcloud max-version>`, and an instance upgraded past it disables the app until a release allows the new major. So with every Nextcloud major (about twice a year, announced months ahead):

1. `./smoke-test.sh <major>` runs the app on a throwaway `nextcloud:<major>` in Docker (SQLite, port 8099) with the limit raised inside the container: create, list and delete rooms, group sharing, `?ref=nextcloud` on the links, the admin setting, no page errors, rooms going with a deleted user, no warnings in `nextcloud.log` (deprecations show up there). It removes the container afterwards (`KEEP=1` leaves it for a look, admin / admin-smoke-test). Browser part: `smoke-test.cjs`, Playwright from Briefing's app.
2. All green: raise `max-version`, add a line to `briefing/CHANGELOG.md`, release as above.

Last run: Nextcloud 35.0.3 on 2026-11-17.

## Tests

`php ../tests/link_check.php` checks the link code (shared with the Moodle plugin).

## Not yet

- Sharing with single users and several groups, more moderators per room.
- Links in calendar events and Talk conversations.
- Personal tickets with confirmed names and an attendance list, see [../README.md](../README.md#next-personal-tickets).

License: AGPL-3.0-or-later, like Nextcloud.
