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

// ---------------- Admin Main ----------------
\define('_MI_WGARTICLE_NAME', 'wgArticle');
\define('_MI_WGARTICLE_DESC', 'This module is for doing following...');
// ---------------- Admin Menu ----------------
\define('_MI_WGARTICLE_ADMENU1', 'Dashboard');
\define('_MI_WGARTICLE_ADMENU2', 'Category');
\define('_MI_WGARTICLE_ADMENU3', 'Article');
\define('_MI_WGARTICLE_ADMENU_PERM', 'Permissions');
\define('_MI_WGARTICLE_ADMENU_CLONE', 'Clone');
\define('_MI_WGARTICLE_ADMENU_FB', 'Feedback');
\define('_MI_WGARTICLE_ADMENU_ABOUT', 'About');
// ---------------- Admin Nav ----------------
\define('_MI_WGARTICLE_ADMIN_PAGER', 'Admin pager');
\define('_MI_WGARTICLE_ADMIN_PAGER_DESC', 'Admin per page list');
// User
\define('_MI_WGARTICLE_USER_PAGER', 'User pager');
\define('_MI_WGARTICLE_USER_PAGER_DESC', 'User per page list');
// Submenu
\define('_MI_WGARTICLE_SMNAME1', 'Index page');
\define('_MI_WGARTICLE_SMNAME2', 'Category');
\define('_MI_WGARTICLE_SMNAME3', 'Article');
\define('_MI_WGARTICLE_SMNAME4', 'Submit Article');
\define('_MI_WGARTICLE_SMNAME5', 'Search');
// Blocks
\define('_MI_WGARTICLE_CATEGORY_BLOCK', 'Category block');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_DESC', 'Category block description');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_CATEGORY', 'Category block  CATEGORY');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_CATEGORY_DESC', 'Category block  CATEGORY description');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_LAST', 'Category block last');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_LAST_DESC', 'Category block last description');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_NEW', 'Category block new');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_NEW_DESC', 'Category block new description');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_RANDOM', 'Category block random');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_RANDOM_DESC', 'Category block random description');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT', 'Category block spotlight');
\define('_MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT_DESC', 'Category block spotlight description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK', 'Article block');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_DESC', 'Article block description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_ARTICLE', 'Article block  ARTICLE');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_ARTICLE_DESC', 'Article block  ARTICLE description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LIST', 'Article block list');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LIST_DESC', 'Article block list description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LAST', 'Article block last');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_LAST_DESC', 'Article block last description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_NEW', 'Article block new');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_NEW_DESC', 'Article block new description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_RANDOM', 'Article block random');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_RANDOM_DESC', 'Article block random description');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT', 'Article block spotlight');
\define('_MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT_DESC', 'Article block spotlight description');
// Config
\define('_MI_WGARTICLE_GROUP_GENERAL', 'General preferences');
\define('_MI_WGARTICLE_GROUP_UPLOAD', 'Upload preferences');
//\define('_MI_WGARTICLE_GROUP_DISPLAY', 'Display preferences');
\define('_MI_WGARTICLE_GROUP_UI', 'UI preferences');
\define('_MI_WGARTICLE_GROUP_OTHERS', 'Misc preferences');
\define('_MI_WGARTICLE_MDESC', 'Meta module description');
\define('_MI_WGARTICLE_MDESC_DESC', 'Insert here module description which should be shown in meta data description');
\define('_MI_WGARTICLE_KEYWORDS', 'Meta keywords');
\define('_MI_WGARTICLE_KEYWORDS_DESC', 'Insert here the keywords (separate by comma) which should be shown in meta data');
\define('_MI_WGARTICLE_EDITOR', 'Select Editor');
\define('_MI_WGARTICLE_EDITOR_DESC', 'Select the editor which should be used for text area fields');
\define('_MI_WGARTICLE_TRUNCATE_MAXCHAR', 'Text max characters');
\define('_MI_WGARTICLE_TRUNCATE_MAXCHAR_DESC', 'Max characters for showing text of a textarea or editor field as short version');
\define('_MI_WGARTICLE_SIZE_MB', 'MB');
\define('_MI_WGARTICLE_MAXSIZE_IMAGE', 'Max size image');
\define('_MI_WGARTICLE_MAXSIZE_IMAGE_DESC', 'Define the max size for uploading images');
\define('_MI_WGARTICLE_MIMETYPES_IMAGE', 'Mime types image');
\define('_MI_WGARTICLE_MIMETYPES_IMAGE_DESC', 'Define the allowed mime types for uploading images');
\define('_MI_WGARTICLE_MAXWIDTH_IMAGE', 'Max width image');
\define('_MI_WGARTICLE_MAXWIDTH_IMAGE_DESC', 'Set the max width to which uploaded images should be scaled (in pixel)<br>0 means, that images keeps the original size. <br>If an image is smaller than maximum value then the image will be not enlarge, it will be save in original width.');
\define('_MI_WGARTICLE_MAXHEIGHT_IMAGE', 'Max height image');
\define('_MI_WGARTICLE_MAXHEIGHT_IMAGE_DESC', 'Set the max height to which uploaded images should be scaled (in pixel)<br>0 means, that images keeps the original size. <br>If an image is smaller than maximum value then the image will be not enlarge, it will be save in original height');
\define('_MI_WGARTICLE_SHOW_BREADCRUMBS', 'Show breadcrumb navigation');
\define('_MI_WGARTICLE_SHOW_BREADCRUMBS_DESC', 'Show breadcrumb navigation which displays the current page in context within the site structure');
\define('_MI_WGARTICLE_SHOW_TAB_CLONE', 'Show tab "Clone" on dashboard page');
\define('_MI_WGARTICLE_SHOW_TAB_FEEDBACK', 'Show tab "Feedback" on dashboard page');
\define('_MI_WGARTICLE_SHOW_COPYRIGHT', 'Show copyright');
\define('_MI_WGARTICLE_SHOW_COPYRIGHT_DESC', 'You can remove the copyright, but a backlinks to www.wedega.com is expected, anywhere on your site');
\define('_MI_WGARTICLE_MAINTAINEDBY', 'Maintained By');
\define('_MI_WGARTICLE_MAINTAINEDBY_DESC', 'Allow url of support site or community');
\define('_MI_WGARTICLE_USE_CATEGORIES', 'Use categories');
\define('_MI_WGARTICLE_USE_CATEGORIES_DESC', 'Define whether you want to use categories for your articles');
\define('_MI_WGARTICLE_SORT', 'Default sorting for articles');
\define('_MI_WGARTICLE_SORT_DESC', 'Define which default setting for sorting articles should be used');
\define('_MI_WGARTICLE_SORT_MODIFIED', 'Sort by date modified');
\define('_MI_WGARTICLE_SORT_CREATED', 'Sort by date created');
\define('_MI_WGARTICLE_SORT_WEIGHT', 'Sort by weight');
\define('_MI_WGARTICLE_SORT_ASCENDING', 'Ascending');
\define('_MI_WGARTICLE_SORT_DESCENDING', 'Descending');
\define('_MI_WGARTICLE_USE_PUBLISH_FROMTO', "Use 'Publish from/Publish to'");
\define('_MI_WGARTICLE_USE_PUBLISH_FROMTO_DESC', 'Define whether you want to use publish from/to for publishing articles. I no, only status is deciding.');
\define('_MI_WGARTICLE_SHOW_CAT_INDEX', 'Show list of categories on index page');
\define('_MI_WGARTICLE_SHOW_CAT_INDEX_DESC', 'Define whether you want to show list of categories on index page');
\define('_MI_WGARTICLE_SHOW_MODULE_NAME', 'Show module name on index page');
\define('_MI_WGARTICLE_SHOW_MODULE_NAME_DESC', 'Define whether you want to show the module name on index page');
\define('_MI_WGARTICLE_INDEX_TITLE', 'Show title on index page');
\define('_MI_WGARTICLE_INDEX_TITLE_DESC', 'Define which title you want to show on index page');
// ---------------- End ----------------
