<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * English strings of mod_briefing.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['briefing:addinstance'] = 'Add a Briefing video room';
$string['briefing:join'] = 'Join the Briefing video room';
$string['briefing:moderate'] = 'Moderate the Briefing video room';
$string['choice'] = 'Teachers pick the service';
$string['choice_desc'] = 'Teachers can pick another service for each activity in its settings.';
$string['color'] = 'Own color';
$string['colorheading'] = 'Room color';
$string['colorheading_desc'] = 'Briefing shows buttons, links and selection in this color when a room is opened from Moodle. Participants can still pick their own. Needs a Briefing instance with the themes plugin, such as brie.fi and group.brie.fi.';
$string['colormode'] = 'Color';
$string['colormode_custom'] = 'Own color';
$string['colormode_none'] = 'Briefing\'s own blue';
$string['colormode_theme'] = 'Brand color of the theme ({$a})';
$string['guestlink'] = 'Link for guests';
$string['guestlink_desc'] = 'People without an account in this course join with this link. It lets them in as participants, never as moderators. Anybody who has it can enter, so share it only with those you invite.';
$string['join'] = 'Join the room';
$string['joinasmoderator'] = 'Join the room as moderator';
$string['moderated'] = 'Moderated room';
$string['moderated_help'] = 'In a moderated room, teachers are moderators: they give roles, mute participants and remove them. Everybody else joins as a participant. Changing this setting later makes a new room.';
$string['moderatorhint'] = 'You open the room as moderator. Your link contains the moderator key - do not share it; use the link for guests below instead.';
$string['modulename'] = 'Briefing';
$string['modulename_help'] = 'A Briefing video room for the course. Audio, video, chat and files are end-to-end encrypted and go directly between the participants; nothing is recorded or stored on a server. Participants join with one click from this page, without an extra account or installation.';
$string['modulenameplural'] = 'Briefing rooms';
$string['newroom'] = 'Make a new room';
$string['newroom_help'] = 'Replaces the room with a new one, for example for a new term. The old links, including the link for guests, stop leading into it.';
$string['openson'] = 'Opens on {$a}.';
$string['pluginadministration'] = 'Briefing administration';
$string['pluginname'] = 'Briefing';
$string['privacy:metadata'] = 'The Briefing activity stores no personal data. It keeps only the room name, the room secret and the moderator key of each activity, and Moodle sends nothing about users to the Briefing instance. Joining opens the room on that instance in the user\'s own browser, which connects to it directly like to any other website; what it processes is described in the privacy statement of that instance.';
$string['quantum'] = 'Quantum-safe room';
$string['quantum_help'] = 'Audio and video get an extra encryption that also withstands future quantum computers. Only current browsers can join (Chrome, Edge, Safari, Firefox from version 128), and the Briefing service has to offer it (brie.fi does); elsewhere the room does not open. Changing this makes a new room.';
$string['room'] = 'Room';
$string['roommode'] = 'Start as';
$string['roommode_chat'] = 'Chat (camera and microphone can be switched on later)';
$string['roommode_video'] = 'Video call';
$string['service'] = 'Service';
$string['service_admin_desc'] = 'Where new rooms open. Audio, video and chat are end-to-end encrypted on every service. Activities keep the service they were made with.';
$string['service_custom'] = 'Own installation';
$string['service_custom_desc'] = 'Your organization runs Briefing itself.';
$string['service_custom_host'] = 'Your own address';
$string['service_custom_url'] = 'Address of your Briefing installation, including its room path';
$string['service_error_empty'] = 'Enter the address of your own Briefing installation.';
$string['service_error_url'] = 'The address must be an https URL without query or fragment, e.g. meet.example.org/room/.';
$string['service_group'] = 'Group calls';
$string['service_group_desc'] = 'For more than 3 people. Video goes through a media server, still end-to-end encrypted.';
$string['service_help'] = 'Standard (brie.fi) suits calls with up to 3 people, video goes directly between the browsers. Group calls (group.brie.fi) suit more people, video goes through a media server. Both are end-to-end encrypted. The room stays the same when the service changes, but people already in a call meet on the old service until they rejoin.';
$string['service_standard'] = 'Standard';
$string['service_standard_desc'] = 'For up to 3 people. Video goes directly between the browsers.';
$string['test'] = 'Try it';
$string['test_desc'] = 'Opens a new, empty room on {$a} with the saved settings, so you see where rooms open and in which color. Save changes first.';
$string['test_open'] = 'Open a test room';
