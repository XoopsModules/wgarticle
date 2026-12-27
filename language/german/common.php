<?php declare(strict_types=1);
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * Wgarticle module
 *
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @since           3.23
 * @author          Xoops Development Team
 */

\define('_CO_WGARTICLE_GDLIBSTATUS', 'GD-Bibliotheksunterstützung: ');
\define('_CO_WGARTICLE_GDLIBVERSION', 'GD-Bibliotheksversion: ');
\define('_CO_WGARTICLE_GDOFF', "<span style='font-weight: bold;'>Deaktiviert</span> (Keine Vorschaubilder verfügbar)");
\define('_CO_WGARTICLE_GDON', "<span style='font-weight: bold;'>Aktiviert</span> (Vorschaubilder verfügbar)");
\define('_CO_WGARTICLE_IMAGEINFO', 'Serverstatus');
\define('_CO_WGARTICLE_MAXPOSTSIZE', 'Maximal zulässige POST-Größe (post_max_size-Direktive in php.ini): ');
\define('_CO_WGARTICLE_MAXUPLOADSIZE', 'Maximal zulässige Upload-Größe (upload_max_filesize-Direktive in php.ini): ');
\define('_CO_WGARTICLE_MEMORYLIMIT', 'Speicherlimit (memory_limit-Direktive in php.ini): ');
\define('_CO_WGARTICLE_METAVERSION', "<span style='font-weight: bold;'>Meta-Version der Downloads:</span> ");
\define('_CO_WGARTICLE_OFF', "<span style='font-weight: bold;'>AUS</span>");
\define('_CO_WGARTICLE_ON', "<span style='font-weight: bold;'>EIN</span>");
\define('_CO_WGARTICLE_SERVERPATH', 'Serverpfad zum XOOPS-Stammverzeichnis: ');
\define('_CO_WGARTICLE_SERVERUPLOADSTATUS', 'Upload-Status des Servers: ');
\define('_CO_WGARTICLE_SPHPINI', "<span style='font-weight: bold;'>Informationen aus der PHP-INI-Datei:</span>");
\define('_CO_WGARTICLE_UPLOADPATHDSC', 'Hinweis: Der Upload-Pfad MUSS den vollständigen Serverpfad zu Ihrem Upload-Verzeichnis enthalten.');

\define('_CO_WGARTICLE_PRINT', "<span style='font-weight: bold;'>Drucken</span>");
\define('_CO_WGARTICLE_PDF', "<span style='font-weight: bold;'>PDF erstellen</span>");

\define('_CO_WGARTICLE_UPGRADEFAILED0', "Aktualisierung fehlgeschlagen – Feld '%s' konnte nicht umbenannt werden");
\define('_CO_WGARTICLE_UPGRADEFAILED1', "Aktualisierung fehlgeschlagen – Neue Felder konnten nicht hinzugefügt werden");
\define('_CO_WGARTICLE_UPGRADEFAILED2', "Aktualisierung fehlgeschlagen – Tabelle '%s' konnte nicht umbenannt werden");
\define('_CO_WGARTICLE_ERROR_COLUMN', 'Datenbankspalte konnte nicht erstellt werden: %s');
\define('_CO_WGARTICLE_ERROR_BAD_XOOPS', 'Dieses Modul benötigt XOOPS %s oder höher (%s ist installiert)');
\define('_CO_WGARTICLE_ERROR_BAD_PHP', 'Dieses Modul benötigt PHP-Version %s oder höher (%s ist installiert)');
\define('_CO_WGARTICLE_ERROR_TAG_REMOVAL', 'Tags konnten nicht aus dem Tag-Modul entfernt werden');

\define('_CO_WGARTICLE_FOLDERS_DELETED_OK', 'Upload-Verzeichnisse wurden gelöscht');

// Fehlermeldungen
\define('_CO_WGARTICLE_ERROR_BAD_DEL_PATH', 'Verzeichnis %s konnte nicht gelöscht werden');
\define('_CO_WGARTICLE_ERROR_BAD_REMOVE', '%s konnte nicht gelöscht werden');
\define('_CO_WGARTICLE_ERROR_NO_PLUGIN', 'Plugin konnte nicht geladen werden');

// Hilfe
\define('_CO_WGARTICLE_DIRNAME', \basename(\dirname(__DIR__, 2)));
\define('_CO_WGARTICLE_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
\define('_CO_WGARTICLE_BACK_2_ADMIN', 'Zurück zur Administration von ');
\define('_CO_WGARTICLE_OVERVIEW', 'Übersicht');

//\define('_CO_WGARTICLE_HELP_DIR', __DIR__);

// Mehrseitige Hilfe
\define('_CO_WGARTICLE_DISCLAIMER', 'Haftungsausschluss');
\define('_CO_WGARTICLE_LICENSE', 'Lizenz');
\define('_CO_WGARTICLE_SUPPORT', 'Support');

// Beispieldaten
\define('_CO_WGARTICLE_ADD_SAMPLEDATA', 'Beispieldaten importieren (löscht ALLE vorhandenen Daten)');
\define('_CO_WGARTICLE_SAMPLEDATA_SUCCESS', 'Beispieldaten wurden erfolgreich importiert');
\define('_CO_WGARTICLE_SAVE_SAMPLEDATA', 'Tabellen als YAML exportieren');
\define('_CO_WGARTICLE_SAVE_SAMPLEDATA_SUCCESS', 'Tabellen wurden erfolgreich als YAML exportiert');
\define('_CO_WGARTICLE_SAVE_SAMPLEDATA_ERROR', 'FEHLER: Export der Tabellen als YAML fehlgeschlagen');
\define('_CO_WGARTICLE_SHOW_SAMPLE_BUTTON', 'Schaltfläche für Beispieldaten anzeigen?');
\define('_CO_WGARTICLE_SHOW_SAMPLE_BUTTON_DESC', 'Wenn Ja, wird dem Administrator die Schaltfläche „Beispieldaten hinzufügen“ angezeigt. Bei der Erstinstallation ist diese Option standardmäßig auf Ja gesetzt.');
\define('_CO_WGARTICLE_EXPORT_SCHEMA', 'Datenbankschema als YAML exportieren');
\define('_CO_WGARTICLE_EXPORT_SCHEMA_SUCCESS', 'Datenbankschema wurde erfolgreich als YAML exportiert');
\define('_CO_WGARTICLE_EXPORT_SCHEMA_ERROR', 'FEHLER: Export des Datenbankschemas als YAML fehlgeschlagen');
\define('_CO_WGARTICLE_ADD_SAMPLEDATA_OK', 'Möchten Sie wirklich die Beispieldaten importieren? (Dabei werden ALLE vorhandenen Daten gelöscht)');
\define('_CO_WGARTICLE_HIDE_SAMPLEDATA_BUTTONS', 'Import-Schaltflächen ausblenden');
\define('_CO_WGARTICLE_SHOW_SAMPLEDATA_BUTTONS', 'Import-Schaltflächen anzeigen');
\define('_CO_WGARTICLE_CONFIRM', 'Bestätigen');

// Buchstabenauswahl
\define('_CO_WGARTICLE_BROWSETOTOPIC', "<span style='font-weight: bold;'>Einträge alphabetisch durchsuchen</span>");
\define('_CO_WGARTICLE_OTHER', 'Sonstige');
\define('_CO_WGARTICLE_ALL', 'Alle');

// Block-Definitionen
\define('_CO_WGARTICLE_ACCESSRIGHTS', 'Zugriffsrechte');
\define('_CO_WGARTICLE_ACTION', 'Aktion');
\define('_CO_WGARTICLE_ACTIVERIGHTS', 'Aktive Rechte');
\define('_CO_WGARTICLE_BADMIN', 'Blockverwaltung');
\define('_CO_WGARTICLE_BLKDESC', 'Beschreibung');
\define('_CO_WGARTICLE_CBCENTER', 'Mitte (zentriert)');
\define('_CO_WGARTICLE_CBLEFT', 'Mitte (links)');
\define('_CO_WGARTICLE_CBRIGHT', 'Mitte (rechts)');
\define('_CO_WGARTICLE_SBLEFT', 'Links');
\define('_CO_WGARTICLE_SBRIGHT', 'Rechts');
\define('_CO_WGARTICLE_SIDE', 'Ausrichtung');
\define('_CO_WGARTICLE_TITLE', 'Titel');
\define('_CO_WGARTICLE_VISIBLE', 'Sichtbar');
\define('_CO_WGARTICLE_VISIBLEIN', 'Sichtbar in');
\define('_CO_WGARTICLE_WEIGHT', 'Reihenfolge');

\define('_CO_WGARTICLE_PERMISSIONS', 'Berechtigungen');
\define('_CO_WGARTICLE_BLOCKS', 'Blockverwaltung');
\define('_CO_WGARTICLE_BLOCKS_DESC', 'Block- und Gruppenverwaltung');

\define('_CO_WGARTICLE_BLOCKS_MANAGMENT', 'Verwalten');
\define('_CO_WGARTICLE_BLOCKS_ADDBLOCK', 'Neuen Block hinzufügen');
\define('_CO_WGARTICLE_BLOCKS_EDITBLOCK', 'Block bearbeiten');
\define('_CO_WGARTICLE_BLOCKS_CLONEBLOCK', 'Block klonen');

// Eigene Blockverwaltung
\define('_CO_WGARTICLE_AGDS', 'Administratorgruppen');
\define('_CO_WGARTICLE_BCACHETIME', 'Cache-Dauer');
\define('_CO_WGARTICLE_BLOCKS_ADMIN', 'Blockverwaltung');

// Template-Verwaltung
\define('_CO_WGARTICLE_TPLSETS', 'Template-Verwaltung');
\define('_CO_WGARTICLE_GENERATE', 'Generieren');
\define('_CO_WGARTICLE_FILENAME', 'Dateiname');

// Menü
\define('_CO_WGARTICLE_ADMENU_MIGRATE', 'Migrieren');
\define('_CO_WGARTICLE_FOLDER_YES', 'Verzeichnis "%s" ist vorhanden');
\define('_CO_WGARTICLE_FOLDER_NO', 'Verzeichnis "%s" ist nicht vorhanden. Erstellen Sie das angegebene Verzeichnis mit CHMOD 777.');
\define('_CO_WGARTICLE_SHOW_DEV_TOOLS', 'Schaltfläche für Entwicklungstools anzeigen?');
\define('_CO_WGARTICLE_SHOW_DEV_TOOLS_DESC', 'Wenn Ja, werden die Registerkarte „Migrieren“ und weitere Entwicklungstools für den Administrator angezeigt.');
\define('_CO_WGARTICLE_ADMENU_FEEDBACK', 'Feedback');

// Prüfung auf neue Version
\define('_CO_WGARTICLE_NEW_VERSION', 'Neue Version: ');

// Verzeichnisprüfung
\define('_CO_WGARTICLE_AVAILABLE', "<span style='color: green;'>Verfügbar</span>");
\define('_CO_WGARTICLE_NOTAVAILABLE', "<span style='color: red;'>Nicht verfügbar</span>");
\define('_CO_WGARTICLE_NOTWRITABLE', "<span style='color: red;'>Berechtigung ( %d ) erforderlich, vorhanden ist jedoch ( %d )</span>");
\define('_CO_WGARTICLE_CREATETHEDIR', 'Verzeichnis erstellen');
\define('_CO_WGARTICLE_SETMPERM', 'Berechtigungen festlegen');
\define('_CO_WGARTICLE_DIRCREATED', 'Das Verzeichnis wurde erstellt');
\define('_CO_WGARTICLE_DIRNOTCREATED', 'Das Verzeichnis konnte nicht erstellt werden');
\define('_CO_WGARTICLE_PERMSET', 'Die Berechtigungen wurden festgelegt');
\define('_CO_WGARTICLE_PERMNOTSET', 'Die Berechtigungen konnten nicht festgelegt werden');

// Dateiprüfung
//\define('_CO_WGARTICLE_AVAILABLE', "<span style='color: green;'>Verfügbar</span>");
//\define('_CO_WGARTICLE_NOTAVAILABLE', "<span style='color: red;'>Nicht verfügbar</span>");
//\define('_CO_WGARTICLE_NOTWRITABLE', "<span style='color: red;'>Berechtigung ( %d ) erforderlich, vorhanden ist jedoch ( %d )</span>");
//\define('_CO_WGARTICLE_COPYTHEFILE', 'Datei kopieren');
//\define('_CO_WGARTICLE_CREATETHEFILE', 'Datei erstellen');
//\define('_CO_WGARTICLE_SETMPERM', 'Berechtigungen festlegen');

\define('_CO_WGARTICLE_FILECOPIED', 'Die Datei wurde kopiert');
\define('_CO_WGARTICLE_FILENOTCOPIED', 'Die Datei konnte nicht kopiert werden');

//\define('_CO_WGARTICLE_PERMSET', 'Die Berechtigungen wurden festgelegt');
//\define('_CO_WGARTICLE_PERMNOTSET', 'Die Berechtigungen konnten nicht festgelegt werden');

// Bildkonfiguration
\define('_CO_WGARTICLE_IMAGE_WIDTH', 'Anzeigebreite des Bildes');
\define('_CO_WGARTICLE_IMAGE_WIDTH_DSC', 'Anzeigebreite für das Bild');
\define('_CO_WGARTICLE_IMAGE_HEIGHT', 'Anzeigehöhe des Bildes');
\define('_CO_WGARTICLE_IMAGE_HEIGHT_DSC', 'Anzeigehöhe für das Bild');
\define('_CO_WGARTICLE_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- KONFIGURATION EXTERNER BILDER ---</span> ');
\define('_CO_WGARTICLE_IMAGE_CONFIG_DSC', '');
\define('_CO_WGARTICLE_IMAGE_UPLOAD_PATH', 'Upload-Pfad für Bilder');
\define('_CO_WGARTICLE_IMAGE_UPLOAD_PATH_DSC', 'Pfad zum Hochladen von Bildern');

// Einstellungen
\define('_CO_WGARTICLE_TRUNCATE_LENGTH', 'Anzahl der Zeichen, auf die lange Textfelder gekürzt werden');
\define('_CO_WGARTICLE_TRUNCATE_LENGTH_DESC', 'Legen Sie die maximale Anzahl der Zeichen fest, auf die lange Textfelder gekürzt werden sollen');

// Modulstatistik
\define('_CO_WGARTICLE_STATS_SUMMARY', 'Modulstatistik');
\define('_CO_WGARTICLE_TOTAL_CATEGORIES', 'Kategorien:');
\define('_CO_WGARTICLE_TOTAL_ITEMS', 'Einträge');
\define('_CO_WGARTICLE_TOTAL_OFFLINE', 'Offline');
\define('_CO_WGARTICLE_TOTAL_PUBLISHED', 'Veröffentlicht');
\define('_CO_WGARTICLE_TOTAL_REJECTED', 'Abgelehnt');
\define('_CO_WGARTICLE_TOTAL_SUBMITTED', 'Eingereicht');
