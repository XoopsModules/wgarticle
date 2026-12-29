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

require_once __DIR__ . '/main.php';

// Admin-Bearbeitung
\define('_MB_WGARTICLE_DISPLAY', 'Anzahl der anzuzeigenden Elemente');
\define('_MB_WGARTICLE_DISPLAY_SPOTLIGHT', "Anzahl der anzuzeigenden Elemente (nur gültig, wenn Sie „Alle“ auswählen)");
\define('_MB_WGARTICLE_LENGTH_TITLE', 'Titellänge');
\define('_MB_WGARTICLE_LENGTH_BODY', 'Länge Inhaltstext');
\define('_MB_WGARTICLE_LENGTH_INFO', 'Definiere die zulässigen Länge. Wenn 0 dann wird der gesamte Text angezeigt');
\define('_MB_WGARTICLE_CATTODISPLAY', 'Anzuzeigende Kategorien');
\define('_MB_WGARTICLE_ALLCAT', 'Alle Kategorien');
// Kategorie
\define('_MB_WGARTICLE_CATEGORY_TO_DISPLAY', 'Anzuzeigende Kategorie');
\define('_MB_WGARTICLE_ALL_CATEGORY', 'Alle Kategorien');
\define('_MB_WGARTICLE_CAT_NAME', 'Name');
\define('_MB_WGARTICLE_CAT_SLUG', 'URL-Kurzname');
\define('_MB_WGARTICLE_CATEGORY_GOTO', 'Zur Kategorie wechseln');
\define('_MB_WGARTICLE_CATEGORY_NOTUSED', 'Kategorien sind derzeit in den Moduleinstellungen nicht aktiviert! Der Block wird daher nicht angezeigt!');
// Artikel
\define('_MB_WGARTICLE_ARTICLE_TO_DISPLAY', 'Anzuzeigender Artikel');
\define('_MB_WGARTICLE_ALL_ARTICLE', 'Alle Artikel');
\define('_MB_WGARTICLE_ARTICLE_GOTO', 'Zum Artikel wechseln');
// ---------------- Ende ----------------
\define('_MB_WGARTICLE_BSORTBY', 'Sortierung der Artikel');
\define('_MB_WGARTICLE_BSORTBY_DEFAULT', 'nach Standardeinstellung in den Modulpräferenzen');
\define('_MB_WGARTICLE_BSORTBY_WEIGHT_ASC', 'nach Gewichtung aufsteigend');
\define('_MB_WGARTICLE_BSORTBY_WEIGHT_DESC', 'nach Gewichtung absteigend');
\define('_MB_WGARTICLE_BSORTBY_DATECREATED_ASC', 'nach Erstelldatum aufsteigend');
\define('_MB_WGARTICLE_BSORTBY_DATECREATED_DESC', 'nach Erstelldatum absteigend');
\define('_MB_WGARTICLE_BSORTBY_DATEMODIFIED_ASC', 'nach Datum letze Bearbeitung aufsteigend');
\define('_MB_WGARTICLE_BSORTBY_DATEMODIFIED_DESC', 'nach Datum letze Bearbeitung absteigend');
\define('_MB_WGARTICLE_BSTYLE', 'Blockstil');
\define('_MB_WGARTICLE_BSTYLE_DEFAULT', 'Tabelle');
\define('_MB_WGARTICLE_BSTYLE_1CARD', '1 Card');
\define('_MB_WGARTICLE_BSTYLE_2CARDS', '2 Cards');
\define('_MB_WGARTICLE_BSTYLE_3CARDS', '3 Cards');
\define('_MB_WGARTICLE_BSTYLE_4CARDS', '4 Cards');
\define('_MB_WGARTICLE_BSTYLE_6CARDS', '6 Cards');
