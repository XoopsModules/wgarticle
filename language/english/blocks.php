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

// Admin Edit
\define('_MB_WGARTICLE_DISPLAY', 'How Many Items to Display');
\define('_MB_WGARTICLE_DISPLAY_SPOTLIGHT', "How Many Items to Display (only valid if you select 'all')");
\define('_MB_WGARTICLE_LENGTH_TITLE', 'Title Length');
\define('_MB_WGARTICLE_LENGTH_BODY', 'Length Bodytext');
\define('_MB_WGARTICLE_LENGTH_INFO', 'Define the allowed length. If 0 then the full text will be displayed');
\define('_MB_WGARTICLE_CATTODISPLAY', 'Categories to Display');
\define('_MB_WGARTICLE_ALLCAT', 'All Categories');
// Category
\define('_MB_WGARTICLE_CATEGORY_TO_DISPLAY', 'Category to Display');
\define('_MB_WGARTICLE_ALL_CATEGORY', 'All Category');
\define('_MB_WGARTICLE_CAT_NAME', 'Name');
\define('_MB_WGARTICLE_CAT_SLUG', 'Slug');
\define('_MB_WGARTICLE_CATEGORY_GOTO', 'Goto Category');
\define('_MB_WGARTICLE_CATEGORY_NOTUSED', 'Categories are currently not activated in module preferences! Block will be not displayed!');
// Article
\define('_MB_WGARTICLE_ARTICLE_TO_DISPLAY', 'Article to Display');
\define('_MB_WGARTICLE_ALL_ARTICLE', 'All Article');
\define('_MB_WGARTICLE_ARTICLE_GOTO', 'Goto Article');
// ---------------- End ----------------
\define('_MB_WGARTICLE_BSORTBY', 'Sorting of articles');
\define('_MB_WGARTICLE_BSORTBY_DEFAULT', 'by default setting of preferences');
\define('_MB_WGARTICLE_BSORTBY_WEIGHT_ASC', 'by weight ascending');
\define('_MB_WGARTICLE_BSORTBY_WEIGHT_DESC', 'by weight descending');
\define('_MB_WGARTICLE_BSORTBY_DATECREATED_ASC', 'by date created ascending');
\define('_MB_WGARTICLE_BSORTBY_DATECREATED_DESC', 'by date created descending');
\define('_MB_WGARTICLE_BSORTBY_DATEMODIFIED_ASC', 'by date modified ascending');
\define('_MB_WGARTICLE_BSORTBY_DATEMODIFIED_DESC', 'by date modified descending');
\define('_MB_WGARTICLE_BSTYLE', 'Block style');
\define('_MB_WGARTICLE_BSTYLE_DEFAULT', 'Table');
\define('_MB_WGARTICLE_BSTYLE_1CARD', '1 Card');
\define('_MB_WGARTICLE_BSTYLE_2CARDS', '2 Cards');
\define('_MB_WGARTICLE_BSTYLE_3CARDS', '3 Cards');
\define('_MB_WGARTICLE_BSTYLE_4CARDS', '4 Cards');
\define('_MB_WGARTICLE_BSTYLE_6CARDS', '6 Cards');
