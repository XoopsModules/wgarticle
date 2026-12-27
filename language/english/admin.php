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

// ---------------- Admin Index ----------------
\define('_AM_WGARTICLE_STATISTICS', 'Statistics');
// There are
\define('_AM_WGARTICLE_THEREARE_CATEGORY', "Categories in the database: <span class='bold'>%s</span>");
\define('_AM_WGARTICLE_THEREARE_ARTICLE', "Articles in the database: <span class='bold'>%s</span>");
// ---------------- Admin Files ----------------
// There are no
\define('_AM_WGARTICLE_THEREARENO_CATEGORY', 'There are no categories');
\define('_AM_WGARTICLE_THEREARENO_ARTICLE', 'There are no articles');
// ---------------- Admin Classes ----------------
// Elements of Category
\define('_AM_WGARTICLE_CATEGORY_SORT', 'Default sorting for articles');
\define('_AM_WGARTICLE_CATEGORY_SORT_TEXT', 'Sorting');
\define('_AM_WGARTICLE_CATEGORY_SORT_MODIFIED', 'Sort by date modified');
\define('_AM_WGARTICLE_CATEGORY_SORT_CREATED', 'Sort by date created');
\define('_AM_WGARTICLE_CATEGORY_SORT_WEIGHT', 'Sort by weight');
\define('_AM_WGARTICLE_CATEGORY_ALL', 'All categories');
// Clone feature
\define('_AM_WGARTICLE_CLONE', 'Clone');
\define('_AM_WGARTICLE_CLONE_DSC', 'Cloning a module has never been this easy! Just type in the name you want for it and hit submit button!');
\define('_AM_WGARTICLE_CLONE_TITLE', 'Clone %s');
\define('_AM_WGARTICLE_CLONE_NAME', 'Choose a name for the new module');
\define('_AM_WGARTICLE_CLONE_NAME_DSC', 'Do not use special characters! <br>Do not choose an existing module dirname or database table name!');
\define('_AM_WGARTICLE_CLONE_INVALIDNAME', 'ERROR: Invalid module name, please try another one!');
\define('_AM_WGARTICLE_CLONE_EXISTS', 'ERROR: Module name already taken, please try another one!');
\define('_AM_WGARTICLE_CLONE_CONGRAT', 'Congratulations! %s was sucessfully created!<br>You may want to make changes in language files.');
\define('_AM_WGARTICLE_CLONE_IMAGEFAIL', 'Attention, we failed creating the new module logo. Please consider modifying assets/images/logo_module.png manually!');
\define('_AM_WGARTICLE_CLONE_FAIL', 'Sorry, we failed in creating the new clone. Maybe you need to temporally set write permissions (CHMOD 777) to modules folder and try again.');
// ---------------- Admin Permissions ----------------
// Permissions
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL', 'Permissions global');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_DESC', 'Permissions global for categories and articles');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_APPROVE', 'Permissions global to approve');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_SUBMIT', 'Permissions global to submit');
\define('_AM_WGARTICLE_PERMISSIONS_GLOBAL_VIEW', 'Permissions global to view');
\define('_AM_WGARTICLE_PERMISSIONS_APPROVE', 'Permissions to approve');
\define('_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC', 'Permissions to approve %s');
\define('_AM_WGARTICLE_PERMISSIONS_SUBMIT', 'Permissions to submit');
\define('_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC', 'Permissions to submit %s');
\define('_AM_WGARTICLE_PERMISSIONS_VIEW', 'Permissions to view');
\define('_AM_WGARTICLE_PERMISSIONS_VIEW_DESC', 'Permissions to view %s');
\define('_AM_WGARTICLE_NO_PERMISSIONS_SET', 'No permission set');
\define('_AM_WGARTICLE_PERMISSIONS_ARTICLES', 'Permissions articles');
\define('_AM_WGARTICLE_PERMISSIONS_ARTICLES_DESC', 'Permissions global for articles');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES', 'Permissions categories');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES_DESC', 'Permissions global for categories');
\define('_AM_WGARTICLE_PERMISSIONS_CATEGORIES_ARTICLES', 'You are using categories, please handle permissions for articles for each category in the category setttings');
// ---------------- Admin Others ----------------
\define('_AM_WGARTICLE_ABOUT_MAKE_DONATION', 'Submit');
\define('_AM_WGARTICLE_SUPPORT_FORUM', 'Support Forum');
\define('_AM_WGARTICLE_DONATION_AMOUNT', 'Donation Amount');
\define('_AM_WGARTICLE_MAINTAINEDBY', ' is maintained by ');
\define('_AM_WGARTICLE_SORT_ASCENDING', 'ascending');
\define('_AM_WGARTICLE_SORT_DESCENDING', 'descending');
// ---------------- End ----------------
