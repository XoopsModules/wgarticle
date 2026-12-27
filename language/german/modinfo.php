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

// ---------------- Admin-Hauptbereich ----------------
\define('_MI_WGARTICLE_NAME', 'wgArticle');
\define('_MI_WGARTICLE_DESC', 'Dieses Modul dient folgenden Zwecken...');
// ---------------- Admin-Menü ----------------
\define('_MI_WGARTICLE_ADMENU1', 'Dashboard');
\define('_MI_WGARTICLE_ADMENU2', 'Kategorien');
\define('_MI_WGARTICLE_ADMENU3', 'Artikel');
\define('_MI_WGARTICLE_ADMENU_PERM', 'Berechtigungen');
\define('_MI_WGARTICLE_ADMENU_CLONE', 'Klonen');
\define('_MI_WGARTICLE_ADMENU_FB', 'Feedback');
\define('_MI_WGARTICLE_ADMENU_ABOUT', 'Über');
// ---------------- Admin-Navigation ----------------
\define('_MI_WGARTICLE_ADMIN_PAGER', 'Seitennavigation im Adminbereich');
\define('_MI_WGARTICLE_ADMIN_PAGER_DESC', 'Anzahl der Einträge pro Seite im Adminbereich');
// Benutzer
\define('_MI_WGARTICLE_USER_PAGER', 'Seitennavigation für Benutzer');
\define('_MI_WGARTICLE_USER_PAGER_DESC', 'Anzahl der Einträge pro Seite im Benutzerbereich');
// Untermenü
\define('_MI_WGARTICLE_SMNAME1', 'Startseite');
\define('_MI_WGARTICLE_SMNAME2', 'Kategorie');
\define('_MI_WGARTICLE_SMNAME3', 'Artikel');
\define('_MI_WGARTICLE_SMNAME4', 'Artikel einreichen');
\define('_MI_WGARTICLE_SMNAME5', 'Suche');
// Blöcke
\define('_MI_WGARTICLE_CATEGORY_BLOCK', 'Kategorie-Block');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_DESC', 'Beschreibung des Kategorie-Blocks');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_CATEGORY', 'Kategorie-Block – Kategorie');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_CATEGORY_DESC', 'Beschreibung des Kategorie-Blocks – Kategorie');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_LAST', 'Kategorie-Block – Neueste');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_LAST_DESC', 'Beschreibung des Kategorie-Blocks – Neueste');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_NEW', 'Kategorie-Block – Neu');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_NEW_DESC', 'Beschreibung des Kategorie-Blocks – Neu');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_RANDOM', 'Kategorie-Block – Zufällig');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_RANDOM_DESC', 'Beschreibung des Kategorie-Blocks – Zufällig');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT', 'Kategorie-Block – Hervorgehoben');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT_DESC', 'Beschreibung des Kategorie-Blocks – Hervorgehoben');
\define('_MI_WGARTICLE_ARTICLE_BLOCK', 'Artikel-Block');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_DESC', 'Beschreibung des Artikel-Blocks');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_ARTICLE', 'Artikel-Block – Artikel');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_ARTICLE_DESC', 'Beschreibung des Artikel-Blocks – Artikel');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LIST', 'Artikel-Block – Liste');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LIST_DESC', 'Beschreibung des Artikel-Blocks – Liste');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LAST', 'Artikel-Block – Neueste');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LAST_DESC', 'Beschreibung des Artikel-Blocks – Neueste');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_NEW', 'Artikel-Block – Neu');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_NEW_DESC', 'Beschreibung des Artikel-Blocks – Neu');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_RANDOM', 'Artikel-Block – Zufällig');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_RANDOM_DESC', 'Beschreibung des Artikel-Blocks – Zufällig');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT', 'Artikel-Block – Hervorgehoben');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT_DESC', 'Beschreibung des Artikel-Blocks – Hervorgehoben');
// Konfiguration
\define('_MI_WGARTICLE_GROUP_GENERAL', 'Allgemeine Einstellungen');
\define('_MI_WGARTICLE_GROUP_UPLOAD', 'Upload-Einstellungen');
//\define('_MI_WGARTICLE_GROUP_DISPLAY', 'Anzeigeeinstellungen');
\define('_MI_WGARTICLE_GROUP_UI', 'Einstellungen der Benutzeroberfläche');
\define('_MI_WGARTICLE_GROUP_OTHERS', 'Sonstige Einstellungen');
\define('_MI_WGARTICLE_MDESC', 'Meta-Modulbeschreibung');
\define('_MI_WGARTICLE_MDESC_DESC', 'Geben Sie hier die Modulbeschreibung ein, die in den Meta-Beschreibungsdaten angezeigt werden soll.');
\define('_MI_WGARTICLE_KEYWORDS', 'Meta-Schlüsselwörter');
\define('_MI_WGARTICLE_KEYWORDS_DESC', 'Geben Sie hier die Schlüsselwörter ein (durch Kommas getrennt), die in den Meta-Daten angezeigt werden sollen.');
\define('_MI_WGARTICLE_EDITOR', 'Editor auswählen');
\define('_MI_WGARTICLE_EDITOR_DESC', 'Wählen Sie den Editor aus, der für Textfelder verwendet werden soll.');
\define('_MI_WGARTICLE_TRUNCATE_MAXCHAR', 'Maximale Textzeichenanzahl');
\define('_MI_WGARTICLE_TRUNCATE_MAXCHAR_DESC', 'Maximale Zeichenanzahl für die gekürzte Anzeige von Texten aus Textfeldern oder Editor-Feldern.');
\define('_MI_WGARTICLE_SIZE_MB', 'MB');
\define('_MI_WGARTICLE_MIMETYPES_IMAGE', 'MIME-Typen für Bilder');
\define('_MI_WGARTICLE_MIMETYPES_IMAGE_DESC', 'Legen Sie die zulässigen MIME-Typen für hochzuladende Bilder fest.');
\define('_MI_WGARTICLE_MAXSIZE_IMAGE', 'Maximale Bildgröße für hochzuladende Bilder');
\define('_MI_WGARTICLE_MAXSIZE_IMAGE_DESC', 'Legen Sie die maximal zulässige Größe für hochzuladende Bilder fest.');
\define('_MI_WGARTICLE_MAXWIDTH_IMAGE', 'Maximale Bildbreite');
\define('_MI_WGARTICLE_MAXWIDTH_IMAGE_DESC', 'Legen Sie die maximale Breite fest, auf die hochgeladene Bilder skaliert werden sollen (in Pixel).<br>0 bedeutet, dass die Bilder ihre Originalgröße behalten.<br>Wenn ein Bild kleiner als der festgelegte Maximalwert ist, wird es nicht vergrößert, sondern in seiner ursprünglichen Breite gespeichert.');
\define('_MI_WGARTICLE_MAXHEIGHT_IMAGE', 'Maximale Bildhöhe');
\define('_MI_WGARTICLE_MAXHEIGHT_IMAGE_DESC', 'Legen Sie die maximale Höhe fest, auf die hochgeladene Bilder skaliert werden sollen (in Pixel).<br>0 bedeutet, dass die Bilder ihre Originalgröße behalten.<br>Wenn ein Bild kleiner als der festgelegte Maximalwert ist, wird es nicht vergrößert, sondern in seiner ursprünglichen Höhe gespeichert.');
\define('_MI_WGARTICLE_SHOW_BREADCRUMBS', 'Breadcrumb-Navigation anzeigen');
\define('_MI_WGARTICLE_SHOW_BREADCRUMBS_DESC', 'Zeigt eine Breadcrumb-Navigation an, die die aktuelle Seite im Kontext der Seitenstruktur darstellt.');
\define('_MI_WGARTICLE_SHOW_TAB_CLONE', 'Registerkarte „Klonen“ auf der Dashboard-Seite anzeigen');
\define('_MI_WGARTICLE_SHOW_TAB_FEEDBACK', 'Registerkarte „Feedback“ auf der Dashboard-Seite anzeigen');
\define('_MI_WGARTICLE_SHOW_COPYRIGHT', 'Copyright-Hinweis anzeigen');
\define('_MI_WGARTICLE_SHOW_COPYRIGHT_DESC', 'Sie können den Copyright-Hinweis entfernen. Es wird jedoch erwartet, dass irgendwo auf Ihrer Website ein Backlink zu www.wedega.com vorhanden ist.');
\define('_MI_WGARTICLE_MAINTAINEDBY', 'Betreut von');
\define('_MI_WGARTICLE_MAINTAINEDBY_DESC', 'Ermöglicht die Angabe einer URL zur Support-Website oder Community.');
\define('_MI_WGARTICLE_USE_CATEGORIES', 'Kategorien verwenden');
\define('_MI_WGARTICLE_USE_CATEGORIES_DESC', 'Legen Sie fest, ob Sie Kategorien für Ihre Artikel verwenden möchten.');
\define('_MI_WGARTICLE_SORT', 'Standardsortierung der Artikel');
\define('_MI_WGARTICLE_SORT_DESC', 'Legen Sie die Standardsortierung für Artikel fest.');
\define('_MI_WGARTICLE_SORT_MODIFIED', 'Nach Änderungsdatum sortieren');
\define('_MI_WGARTICLE_SORT_CREATED', 'Nach Erstellungsdatum sortieren');
\define('_MI_WGARTICLE_SORT_WEIGHT', 'Nach Reihenfolge sortieren');
\define('_MI_WGARTICLE_SORT_ASCENDING', 'Aufsteigend');
\define('_MI_WGARTICLE_SORT_DESCENDING', 'Absteigend');
\define('_MI_WGARTICLE_USE_PUBLISH_FROMTO', '„Veröffentlichen von/bis“ verwenden');
\define('_MI_WGARTICLE_USE_PUBLISH_FROMTO_DESC', 'Legen Sie fest, ob für die Veröffentlichung von Artikeln ein Veröffentlichungszeitraum (von/bis) verwendet werden soll. Wenn Nein, entscheidet ausschließlich der Status über die Veröffentlichung.');
\define('_MI_WGARTICLE_SHOW_CAT_INDEX', 'Kategorienliste auf der Startseite anzeigen');
\define('_MI_WGARTICLE_SHOW_CAT_INDEX_DESC', 'Legen Sie fest, ob die Kategorienliste auf der Startseite angezeigt werden soll');
\define('_MI_WGARTICLE_SHOW_MODULE_NAME', 'Modulnamen auf der Startseite');
\define('_MI_WGARTICLE_SHOW_MODULE_NAME_DESC', 'Legen Sie fest, ob der Modulname auf der Startseite angezeigt werden soll');
\define('_MI_WGARTICLE_INDEX_TITLE', 'Überschrift auf der Startseite');
\define('_MI_WGARTICLE_INDEX_TITLE_DESC', 'Legen Sie fest, welche Überschrift auf der Startseite angezeigt werden soll');
// ---------------- Ende ----------------
