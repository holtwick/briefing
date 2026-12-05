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
 * German strings of mod_briefing.
 *
 * @package    mod_briefing
 * @copyright  2026 Dirk Holtwick
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['briefing:addinstance'] = 'Briefing-Videoraum hinzufügen';
$string['briefing:join'] = 'Briefing-Videoraum betreten';
$string['briefing:moderate'] = 'Briefing-Videoraum moderieren';
$string['choice'] = 'Lehrende wählen den Dienst';
$string['choice_desc'] = 'Lehrende können in den Einstellungen jeder Aktivität einen anderen Dienst wählen.';
$string['color'] = 'Eigene Farbe';
$string['colorheading'] = 'Raumfarbe';
$string['colorheading_desc'] = 'Briefing zeigt Buttons, Links und Auswahl in dieser Farbe, wenn ein Raum aus Moodle geöffnet wird. Teilnehmende können weiterhin eine eigene wählen. Braucht eine Briefing-Instanz mit dem Themes-Plugin, etwa brie.fi und group.brie.fi.';
$string['colormode'] = 'Farbe';
$string['colormode_custom'] = 'Eigene Farbe';
$string['colormode_none'] = 'Das Blau von Briefing';
$string['colormode_theme'] = 'Markenfarbe des Designs ({$a})';
$string['guestlink'] = 'Link für Gäste';
$string['guestlink_desc'] = 'Personen ohne Zugang zu diesem Kurs treten mit diesem Link ein. Er lässt sie als Teilnehmende hinein, nie als Moderation. Wer ihn hat, kommt hinein - geben Sie ihn nur an Eingeladene weiter.';
$string['join'] = 'Raum betreten';
$string['joinasmoderator'] = 'Raum als Moderation betreten';
$string['moderated'] = 'Moderierter Raum';
$string['moderated_help'] = 'In einem moderierten Raum moderieren die Lehrenden: Sie vergeben Rollen, schalten Teilnehmende stumm und entfernen sie. Alle anderen treten als Teilnehmende ein. Eine spätere Änderung dieser Einstellung legt einen neuen Raum an.';
$string['moderatorhint'] = 'Sie öffnen den Raum als Moderation. Ihr Link enthält den Moderationsschlüssel - geben Sie ihn nicht weiter, sondern den Link für Gäste unten.';
$string['modulename'] = 'Briefing';
$string['modulename_help'] = 'Ein Briefing-Videoraum für den Kurs. Ton, Bild, Chat und Dateien sind Ende-zu-Ende-verschlüsselt und gehen direkt zwischen den Teilnehmenden; nichts wird aufgezeichnet oder auf einem Server gespeichert. Teilnehmende treten mit einem Klick von dieser Seite ein, ohne zusätzliches Konto oder Installation.';
$string['modulenameplural'] = 'Briefing-Räume';
$string['newroom'] = 'Neuen Raum anlegen';
$string['newroom_help'] = 'Ersetzt den Raum durch einen neuen, etwa für ein neues Semester. Die alten Links, auch der Link für Gäste, führen dann nicht mehr hinein.';
$string['openson'] = 'Öffnet auf {$a}.';
$string['pluginadministration'] = 'Briefing-Verwaltung';
$string['pluginname'] = 'Briefing';
$string['privacy:metadata'] = 'Die Briefing-Aktivität speichert keine personenbezogenen Daten. Sie hält nur Raumname, Raumgeheimnis und Moderationsschlüssel jeder Aktivität und Moodle sendet nichts über Nutzer an die Briefing-Instanz. Beim Beitreten öffnet sich der Raum auf dieser Instanz im eigenen Browser, der sich wie mit jeder anderen Website direkt mit ihr verbindet; was sie dabei verarbeitet, steht in der Datenschutzerklärung der Instanz.';
$string['quantum'] = 'Quantensicherer Raum';
$string['quantum_help'] = 'Bild und Ton werden zusätzlich so verschlüsselt, dass sie auch künftigen Quantencomputern standhalten. Nur aktuelle Browser können teilnehmen (Chrome, Edge, Safari, Firefox ab Version 128), und der Briefing-Dienst muss es anbieten (brie.fi tut das); anderswo öffnet sich der Raum nicht. Eine Änderung erzeugt einen neuen Raum.';
$string['room'] = 'Raum';
$string['roommode'] = 'Start als';
$string['roommode_chat'] = 'Chat (Kamera und Mikrofon lassen sich später einschalten)';
$string['roommode_video'] = 'Videoanruf';
$string['service'] = 'Dienst';
$string['service_admin_desc'] = 'Wo neue Räume öffnen. Ton, Bild und Chat sind bei jedem Dienst Ende-zu-Ende-verschlüsselt. Aktivitäten behalten den Dienst, mit dem sie angelegt wurden.';
$string['service_custom'] = 'Eigene Installation';
$string['service_custom_desc'] = 'Ihre Organisation betreibt Briefing selbst.';
$string['service_custom_host'] = 'Ihre eigene Adresse';
$string['service_custom_url'] = 'Adresse Ihrer Briefing-Installation, einschließlich Raumpfad';
$string['service_error_empty'] = 'Bitte die Adresse Ihrer eigenen Briefing-Installation eingeben.';
$string['service_error_url'] = 'Die Adresse muss eine https-URL ohne Query und Fragment sein, z. B. meet.example.org/room/.';
$string['service_group'] = 'Gruppengespräche';
$string['service_group_desc'] = 'Für mehr als 3 Personen. Das Video läuft über einen Medienserver, weiterhin Ende-zu-Ende-verschlüsselt.';
$string['service_help'] = 'Standard (brie.fi) passt für Gespräche mit bis zu 3 Personen, das Video geht direkt zwischen den Browsern. Gruppengespräche (group.brie.fi) passen für mehr Personen, das Video läuft über einen Medienserver. Beide sind Ende-zu-Ende-verschlüsselt. Der Raum bleibt bei einem Wechsel derselbe, wer gerade im Gespräch ist, bleibt aber bis zum erneuten Betreten auf dem alten Dienst.';
$string['service_standard'] = 'Standard';
$string['service_standard_desc'] = 'Für bis zu 3 Personen. Das Video geht direkt zwischen den Browsern.';
$string['test'] = 'Ausprobieren';
$string['test_desc'] = 'Öffnet einen neuen, leeren Raum auf {$a} mit den gespeicherten Einstellungen. So sehen Sie, wo Räume öffnen und in welcher Farbe. Änderungen vorher speichern.';
$string['test_open'] = 'Testraum öffnen';
