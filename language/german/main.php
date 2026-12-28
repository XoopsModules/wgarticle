<?php

declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgArticle module for xoops
 *
 * @copyright    2026 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgarticle
 * @author       Goffy - Wedega Webdesign Gabor - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

 // ---------------- Hauptbereich ----------------
\define('_MD_WGARTICLE_HOME', 'Startseite');
\define('_MD_WGARTICLE_INDEX', 'wgArticle-Übersicht');
\define('_MD_WGARTICLE_DESC', 'Dieses Modul dient folgenden Zwecken...');
\define('_MD_WGARTICLE_NO_PDF_LIBRARY', 'Die TCPDF-Bibliotheken sind noch nicht vorhanden. Bitte laden Sie diese in das Verzeichnis root/Frameworks hoch.');
\define('_MD_WGARTICLE_NO', 'Nein');
\define('_MD_WGARTICLE_DETAILS', 'Details anzeigen');
\define('_MD_WGARTICLE_BROKEN', 'Defekt melden');
// ---------------- Inhalte ----------------
\define('_MD_WGARTICLE_SLUG_DESCR', 'Legen Sie einen URL-Kurznamen für die Suchmaschinenoptimierung (SEO) fest. Für den Kurznamen sind nur die Zeichen a-z und 0-9 zulässig!<br>Der Kurzname muss eindeutig sein!<br>Wenn Sie das Feld leer lassen, wird automatisch ein gültiger Kurzname erstellt!');
// Übersicht
\define('_MD_WGARTICLE_INDEX_THEREARE_NO_CATEGORIES', 'Es sind keine Kategorien vorhanden');
\define('_MD_WGARTICLE_INDEX_LATEST_CATEGORIES', 'Neueste Kategorien');
\define('_MD_WGARTICLE_INDEX_THEREARE', 'Es sind %s Artikel vorhanden');
\define('_MD_WGARTICLE_INDEX_THEREARE_NO_ARTICLES', 'Es sind keine Artikel vorhanden');
\define('_MD_WGARTICLE_INDEX_LATEST_ARTICLES', 'Neueste Artikel');
// Kategorie
\define('_MD_WGARTICLE_CATEGORIES', 'Kategorien');
\define('_MD_WGARTICLE_CATEGORY', 'Kategorie');
\define('_MD_WGARTICLE_CATEGORY_DETAILS', 'Kategoriedetails');
\define('_MD_WGARTICLE_CATEGORY_LIST', 'Kategorienliste');
\define('_MD_WGARTICLE_CATEGORY_TITLE', 'Kategorietitel');
\define('_MD_WGARTICLE_CATEGORY_DESC', 'Kategoriebeschreibung');
\define('_MD_WGARTICLE_CATEGORY_ADD', 'Kategorie hinzufügen');
\define('_MD_WGARTICLE_CATEGORY_EDIT', 'Kategorie bearbeiten');
\define('_MD_WGARTICLE_CATEGORY_DELETE', 'Kategorie löschen');
\define('_MD_WGARTICLE_CATEGORY_SELECT', 'Kategorie auswählen');
// Beschriftungen der Kategorie
\define('_MD_WGARTICLE_CATEGORY_ID', 'ID');
\define('_MD_WGARTICLE_CATEGORY_NAME', 'Name');
\define('_MD_WGARTICLE_CATEGORY_SLUG', 'URL-Kurzname');
\define('_MD_WGARTICLE_CATEGORY_DESCR', 'Beschreibung');
\define('_MD_WGARTICLE_CATEGORY_IMAGE', 'Bild');
\define('_MD_WGARTICLE_CATEGORY_IMAGE_UPLOADS', 'Bild in %s :');
\define('_MD_WGARTICLE_CATEGORY_WEIGHT', 'Reihenfolge');
\define('_MD_WGARTICLE_CATEGORY_DATE_MODIFIED', 'Änderungsdatum');
\define('_MD_WGARTICLE_CATEGORY_SUBMITTER', 'Einreicher');
// Artikel
\define('_MD_WGARTICLE_ARTICLES', 'Artikel');
\define('_MD_WGARTICLE_ARTICLE', 'Artikel');
\define('_MD_WGARTICLE_ARTICLE_ADD', 'Artikel hinzufügen');
\define('_MD_WGARTICLE_ARTICLE_EDIT', 'Artikel bearbeiten');
\define('_MD_WGARTICLE_ARTICLE_DELETE', 'Artikel löschen');
\define('_MD_WGARTICLE_ARTICLE_CLONE', 'Artikel klonen');
\define('_MD_WGARTICLE_ARTICLE_DETAILS', 'Artikeldetails');
\define('_MD_WGARTICLE_ARTICLE_LIST', 'Artikelliste');
\define('_MD_WGARTICLE_ARTICLE_DESC', 'Artikelbeschreibung');
// Beschriftungen des Artikels
\define('_MD_WGARTICLE_ARTICLE_ID', 'ID');
\define('_MD_WGARTICLE_ARTICLE_CATID', 'Kategorie-ID');
\define('_MD_WGARTICLE_ARTICLE_TITLE', 'Titel');
\define('_MD_WGARTICLE_ARTICLE_SLUG', 'URL-Kurzname');
\define('_MD_WGARTICLE_ARTICLE_BODY', 'Inhalt');
\define('_MD_WGARTICLE_ARTICLE_IMAGE', 'Bild');
\define('_MD_WGARTICLE_ARTICLE_IMAGE_UPLOADS', 'Bild in %s :');
\define('_MD_WGARTICLE_ARTICLE_STATUS', 'Status');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH', 'Veröffentlichungsdatum');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_FROM', 'von');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_TO', 'bis');
\define('_MD_WGARTICLE_ARTICLE_WEIGHT', 'Reihenfolge');
\define('_MD_WGARTICLE_ARTICLE_DATE_CREATED', 'Erstellungsdatum');
\define('_MD_WGARTICLE_ARTICLE_DATE_MODIFIED', 'Änderungsdatum');
\define('_MD_WGARTICLE_ARTICLE_SUBMITTER', 'Einreicher');
// Absenden
\define('_MD_WGARTICLE_SUBMIT', 'Absenden');
\define('_MD_WGARTICLE_SAVE', 'Speichern');
// Formular
\define('_MD_WGARTICLE_FORM_OK', 'Erfolgreich gespeichert');
\define('_MD_WGARTICLE_FORM_DELETE_OK', 'Erfolgreich gelöscht');
\define('_MD_WGARTICLE_FORM_SURE_DELETE', "Möchten Sie folgenden Eintrag wirklich löschen: <b><span style='color : Red;'>%s </span></b>");
\define('_MD_WGARTICLE_FORM_SURE_RENEW', "Möchten Sie folgenden Eintrag wirklich aktualisieren: <b><span style='color : Red;'>%s </span></b>");
// Allgemein
\define('_MD_WGARTICLE_FORM_UPLOAD', 'Datei hochladen');
\define('_MD_WGARTICLE_FORM_UPLOAD_NEW', 'Neue Datei hochladen: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_SIZE', 'Maximale Dateigröße: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_SIZE_MB', 'MB');
\define('_MD_WGARTICLE_FORM_UPLOAD_IMG_WIDTH', 'Maximale Bildbreite: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_IMG_HEIGHT', 'Maximale Bildhöhe: ');
\define('_MD_WGARTICLE_FORM_IMAGE_PATH', 'Dateien in %s :');
\define('_MD_WGARTICLE_FORM_ACTION', 'Aktion');
\define('_MD_WGARTICLE_FORM_EDIT', 'Bearbeiten');
\define('_MD_WGARTICLE_FORM_DELETE', 'Löschen');
// Status
\define('_MD_WGARTICLE_STATUS_NONE', 'Kein Status');
\define('_MD_WGARTICLE_STATUS_OFFLINE', 'Offline');
\define('_MD_WGARTICLE_STATUS_ONLINE', 'Online');
\define('_MD_WGARTICLE_STATUS_SUBMITTED', 'Eingereicht');
\define('_MD_WGARTICLE_STATUS_APPROVED', 'Freigegeben');
// Position des Bildes
\define('_MD_WGARTICLE_IMAGEPOS', 'Bildposition');
\define('_MD_WGARTICLE_IMAGEPOS_TOP', 'Vor dem Inhalt anzeigen');
\define('_MD_WGARTICLE_IMAGEPOS_LEFT', 'Links neben dem Inhalt anzeigen');
\define('_MD_WGARTICLE_IMAGEPOS_RIGHT', 'Rechts neben dem Inhalt anzeigen');
\define('_MD_WGARTICLE_IMAGEPOS_BOTTOM', 'Nach dem Inhalt anzeigen');
\define('_MD_WGARTICLE_IMAGE_FOR', 'Bild für');
// ---------------- Drucken ----------------
\define('_MD_WGARTICLE_PRINT', 'Drucken');
// Fehlermeldungen
\define('_MD_WGARTICLE_INVALID_DATE', 'Ungültiges Datum');
\define('_MD_WGARTICLE_INVALID_PARAM', 'Ungültiger Parameter');
\define('_MD_WGARTICLE_INVALID_CATID', 'Ungültige Kategorie');
\define('_MD_WGARTICLE_NO_PERM', 'Sie haben nicht die Berechtigung zum Ansehen dieses Objekts');
// Admin-Link
\define('_MD_WGARTICLE_ADMIN', 'Administration');
// ---------------- Ende ----------------
