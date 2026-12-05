# Changelog

All notable changes to the Briefing app for Nextcloud. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/); the version heading must match `appinfo/info.xml`.

## 1.1.2

### Fixed

- The app store shows the screenshots again, with the current room list (service choice) and the administration settings.

## 1.1.1

### Fixed

- The app store shows the current screenshots of 1.1.0 (room list with the service choice, administration settings).

## 1.1.0

### Added

- Own entry "Briefing" in the administration settings, instead of a block under "Additional settings".
- The admin picks where new rooms open: Standard (brie.fi), Group calls (group.brie.fi, for more than 3 people) or an own Briefing installation. The address of the own installation may be typed without `https://` and without the trailing slash.
- Users pick the service for each new room, with a line on what each one is for. Admins can turn the choice off.
- "Open a test room" in the admin section: a new, empty room with the saved service and color.
- Quantum-safe rooms: a new room can get an extra encryption of audio and video that also withstands future quantum computers. Only current browsers can join such a room (Chrome, Edge, Safari, Firefox from version 128). Needs a Briefing instance that offers it, such as brie.fi and group.brie.fi.
- Room color: rooms opened from Nextcloud show buttons and links in Nextcloud's theme color, or in a color the admin sets, or in Briefing's own blue. Needs a Briefing instance with the themes plugin, such as brie.fi and group.brie.fi.

### Changed

- Each new room keeps the service it was made with; changing the admin setting no longer moves it. Rooms from earlier versions follow the admin setting, as before.
- The instance for larger groups is `https://group.brie.fi/ng/`; a setting of `https://group.brie.fi/` from 1.0.1 is read as Group calls.
- New rooms get a room secret of 256 random bits instead of 128. Existing rooms and their links are unchanged.

## 1.0.1

### Changed

- Supports Nextcloud 35.
- The admin setting points to `https://group.brie.fi/` for calls with many participants.

## 1.0.0

### Changed

- First stable release; no functional change since 0.1.0.
- App store listing with screenshots.

## 0.1.0

### Added

- Briefing entry in the app menu with one's own rooms and those shared with one's groups.
- Create a room with a name, optionally shared with one group, moderated by default, as video call or chat.
- The owner joins a moderated room as moderator and copies the link for guests; group members join as participants.
- Admin setting for the Briefing instance (empty: the official instance `https://brie.fi/ng/`).
- Rooms of a deleted user are deleted with them.
