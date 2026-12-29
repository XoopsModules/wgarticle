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

require_once __DIR__ . '/common.php';
require_once __DIR__ . '/main.php';

// ---------------- Admin-Übersicht ----------------
\define('_AM_WGARTICLE_STATISTICS', 'Statistiken');
// Anzahl
\define('_AM_WGARTICLE_THEREARE_CATEGORY', "Kategorien in der Datenbank: <span class='bold'>%s</span>");
\define('_AM_WGARTICLE_THEREARE_ARTICLE', "Artikel in der Datenbank: <span class='bold'>%s</span>");
// ---------------- Admin-Dateien ----------------
// Es gibt keine
\define('_AM_WGARTICLE_THEREARENO_CATEGORY', 'Es sind keine Kategorien vorhanden');
\define('_AM_WGARTICLE_THEREARENO_ARTICLE', 'Es sind keine Artikel vorhanden');
// ---------------- Admin-Klassen ----------------
// Kategorieelemente
\define('_AM_WGARTICLE_CATEGORY_SORT', 'Standardsortierung der Artikel');
\define('_AM_WGARTICLE_CATEGORY_SORT_TEXT', 'Sortierung');
\define('_AM_WGARTICLE_CATEGORY_SORT_MODIFIED', 'Nach Änderungsdatum sortieren');
\define('_AM_WGARTICLE_CATEGORY_SORT_CREATED', 'Nach Erstellungsdatum sortieren');
\define('_AM_WGARTICLE_CATEGORY_SORT_WEIGHT', 'Nach Gewichtung sortieren');
\define('_AM_WGARTICLE_CATEGORY_ALL', 'Alle Kategorien');
// Klon-Funktion
\define('_AM_WGARTICLE_CLONE', 'Klonen');
\define('_AM_WGARTICLE_CLONE_DSC', 'Das Klonen eines Moduls war noch nie so einfach! Geben Sie einfach den gewünschten Namen ein und klicken Sie auf die Schaltfläche „Absenden“!');
\define('_AM_WGARTICLE_CLONE_TITLE', '%s klonen');
\define('_AM_WGARTICLE_CLONE_NAME', 'Wählen Sie einen Namen für das neue Modul');
\define('_AM_WGARTICLE_CLONE_NAME_DSC', 'Verwenden Sie keine Sonderzeichen! <br>Wählen Sie keinen bereits vorhandenen Modul-Verzeichnisnamen oder Datenbanktabellennamen!');
\define('_AM_WGARTICLE_CLONE_INVALIDNAME', 'FEHLER: Ungültiger Modulname. Bitte versuchen Sie es mit einem anderen Namen!');
\define('_AM_WGARTICLE_CLONE_EXISTS', 'FEHLER: Dieser Modulname ist bereits vergeben. Bitte wählen Sie einen anderen Namen!');
\define('_AM_WGARTICLE_CLONE_CONGRAT', 'Herzlichen Glückwunsch! %s wurde erfolgreich erstellt!<br>Möglicherweise müssen Sie noch Änderungen an den Sprachdateien vornehmen.');
\define('_AM_WGARTICLE_CLONE_IMAGEFAIL', 'Achtung: Das neue Modullogo konnte nicht erstellt werden. Bitte passen Sie die Datei assets/images/logo_module.png gegebenenfalls manuell an!');
\define('_AM_WGARTICLE_CLONE_FAIL', 'Leider konnte das Modul nicht geklont werden. Möglicherweise müssen Sie vorübergehend Schreibrechte (CHMOD 777) für den modules-Ordner setzen und es erneut versuchen.');
// ---------------- Admin-Berechtigungen ----------------
// Berechtigungen
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL', 'Globale Berechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_DESC', 'Globale Berechtigungen für Kategorien und Artikel');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_APPROVE', 'Globale Berechtigungen zur Freigabe');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_SUBMIT', 'Globale Berechtigungen zum Einreichen');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_VIEW', 'Globale Berechtigungen zum Anzeigen');
\define('_AM_WGARTICLE_PERMISSIONS_APPROVE', 'Freigabeberechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC', 'Berechtigungen zur Freigabe von %s');
\define('_AM_WGARTICLE_PERMISSIONS_SUBMIT', 'Einreichungsberechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC', 'Berechtigungen zum Einreichen von %s');
\define('_AM_WGARTICLE_PERMISSIONS_VIEW', 'Anzeigeberechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_VIEW_DESC', 'Berechtigungen zum Anzeigen von %s');
\define('_AM_WGARTICLE_NO_PERMISSIONS_SET', 'Keine Berechtigungen festgelegt');
\define('_AM_WGARTICLE_PERMISSIONS_ARTICLES', 'Artikelberechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_ARTICLES_DESC', 'Globale Berechtigungen für Artikel');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES', 'Kategorieberechtigungen');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES_DESC', 'Globale Berechtigungen für Kategorien');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES_ARTICLES', 'Sie verwenden Kategorien. Bitte verwalten Sie die Berechtigungen für Artikel jeder Kategorie in den jeweiligen Kategorieeinstellungen.');
// ---------------- Sonstiges im Adminbereich ----------------
\define('_AM_WGARTICLE_ABOUT_MAKE_DONATION', 'Absenden');
\define('_AM_WGARTICLE_SUPPORT_FORUM', 'Support-Forum');
\define('_AM_WGARTICLE_DONATION_AMOUNT', 'Spendenbetrag');
\define('_AM_WGARTICLE_MAINTAINEDBY', ' wird betreut von ');
\define('_AM_WGARTICLE_SORT_ASCENDING', 'aufsteigend');
\define('_AM_WGARTICLE_SORT_DESCENDING', 'absteigend');
// ---------------- Ende ----------------
