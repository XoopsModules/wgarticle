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

// 
$moduleDirName      = \basename(__DIR__);
$moduleDirNameUpper = \mb_strtoupper($moduleDirName);

include \XOOPS_ROOT_PATH . '/modules/' . $moduleDirName . '/preloads/autoloader.php';

$helper = XoopsModules\Wgarticle\Helper::getInstance();
$permissionHandler = $helper->getHandler('Permission');

// ------------------- Informations ------------------- //
$modversion = [
    'name'                => _MI_WGARTICLE_NAME,
    'version'             => '1.0.0',
    'description'         => _MI_WGARTICLE_DESC,
    'author'              => 'Goffy - Wedega Webdesign Gabor',
    'author_mail'         => 'webmaster@wedega.com',
    'author_website_url'  => 'https://xoops.wedega.com',
    'author_website_name' => 'XOOPS Project on Wedega',
    'credits'             => 'Goffy, XOOPS Development Team',
    'license'             => 'GPL 2.0 or later',
    'license_url'         => 'https://www.gnu.org/licenses/gpl-3.0.en.html',
    'help'                => 'page=help',
    'release_info'        => '',
    'release_file'        => \XOOPS_URL . '/modules/wgarticle/docs/',
    'release_date'        => '2026/10/13',
    'manual'              => '',
    'manual_file'         => \XOOPS_URL . '/modules/wgarticle/docs/',
    'min_php'             => '8.4',
    'min_xoops'           => '2.7.3',
    'min_admin'           => '1.2',
    'min_db'              => ['mysql' => '5.6', 'mysqli' => '5.6'],
    'image'               => 'assets/images/logoModule.png',
    'dirname'             => \basename(__DIR__),
    'dirmoduleadmin'      => 'Frameworks/moduleclasses/moduleadmin',
    'sysicons16'          => '../../Frameworks/moduleclasses/icons/16',
    'sysicons32'          => '../../Frameworks/moduleclasses/icons/32',
    'modicons16'          => 'assets/icons/16',
    'modicons32'          => 'assets/icons/32',
    'demo_site_url'       => '',
    'demo_site_name'      => '',
    'support_url'         => 'https://xoops.org/modules/newbb',
    'support_name'        => 'Support Forum',
    'module_website_url'  => 'www.xoops.org',
    'module_website_name' => 'XOOPS Project',
    'release'             => '09/20/2026',
    'module_status'       => 'Beta 1',
    'system_menu'         => 1,
    'hasAdmin'            => 1,
    'hasMain'             => 1,
    'adminindex'          => 'admin/index.php',
    'adminmenu'           => 'admin/menu.php',
    'onInstall'           => 'include/install.php',
    'onUninstall'         => 'include/uninstall.php',
    'onUpdate'            => 'include/update.php',
];
// ------------------- Templates ------------------- //
$modversion['templates'] = [
    // Admin templates
    ['file' => 'wgarticle_admin_about.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_header.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_index.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_category.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_article.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_permission.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_clone.tpl', 'description' => '', 'type' => 'admin'],
    ['file' => 'wgarticle_admin_footer.tpl', 'description' => '', 'type' => 'admin'],
    // User templates
    ['file' => 'wgarticle_header.tpl', 'description' => ''],
    ['file' => 'wgarticle_index.tpl', 'description' => ''],
    ['file' => 'wgarticle_category.tpl', 'description' => ''],
    ['file' => 'wgarticle_category_list.tpl', 'description' => ''],
    ['file' => 'wgarticle_category_item.tpl', 'description' => ''],
    ['file' => 'wgarticle_article.tpl', 'description' => ''],
    ['file' => 'wgarticle_article_list.tpl', 'description' => ''],
    ['file' => 'wgarticle_article_item.tpl', 'description' => ''],
    ['file' => 'wgarticle_breadcrumbs.tpl', 'description' => ''],
    ['file' => 'wgarticle_article_pdf.tpl', 'description' => ''],
    ['file' => 'wgarticle_article_print.tpl', 'description' => ''],
    ['file' => 'wgarticle_footer.tpl', 'description' => ''],
];
// ------------------- Mysql ------------------- //
$modversion['sqlfile']['mysql'] = 'sql/mysql.sql';
// Tables
$modversion['tables'] = [
    'wgarticle_category',
    'wgarticle_article',
];
// ------------------- Search ------------------- //
$modversion['hasSearch'] = 1;
$modversion['search'] = [
    'file' => 'include/search.inc.php',
    'func' => 'wgarticle_search',
];
// ------------------- Menu ------------------- //
$currdirname  = isset($GLOBALS['xoopsModule']) && \is_object($GLOBALS['xoopsModule']) ? $GLOBALS['xoopsModule']->getVar('dirname') : 'system';
if ($currdirname == $moduleDirName) {
    $modversion['sub'][] = [
        'name' => \_MI_WGARTICLE_SMNAME1,
        'url'  => 'index.php',
    ];
    // Sub category
    $modversion['sub'][] = [
        'name' => _MI_WGARTICLE_SMNAME2,
        'url'  => 'category.php',
    ];
    // Sub article
    $modversion['sub'][] = [
        'name' => _MI_WGARTICLE_SMNAME3,
        'url'  => 'article.php',
    ];
    // Sub Submit
    if ($permissionHandler->getPermCategorySubmit()) {
        $modversion['sub'][] = [
            'name' => _MI_WGARTICLE_SMNAME4,
            'url'  => 'article.php?op=new',
        ];
    }
}
// ------------------- Default Blocks ------------------- //
// Category last
$modversion['blocks'][] = [
    'file'        => 'category.php',
    'name'        => _MI_WGARTICLE_CATEGORY_BLOCK_LAST,
    'description' => _MI_WGARTICLE_CATEGORY_BLOCK_LAST_DESC,
    'show_func'   => 'b_wgarticle_category_show',
    'edit_func'   => 'b_wgarticle_category_edit',
    'template'    => 'wgarticle_block_category.tpl',
    'options'     => 'last|5|25|0',
];
// Category new
$modversion['blocks'][] = [
    'file'        => 'category.php',
    'name'        => _MI_WGARTICLE_CATEGORY_BLOCK_NEW,
    'description' => _MI_WGARTICLE_CATEGORY_BLOCK_NEW_DESC,
    'show_func'   => 'b_wgarticle_category_show',
    'edit_func'   => 'b_wgarticle_category_edit',
    'template'    => 'wgarticle_block_category.tpl',
    'options'     => 'new|5|25|0',
];
// Category random
$modversion['blocks'][] = [
    'file'        => 'category.php',
    'name'        => _MI_WGARTICLE_CATEGORY_BLOCK_RANDOM,
    'description' => _MI_WGARTICLE_CATEGORY_BLOCK_RANDOM_DESC,
    'show_func'   => 'b_wgarticle_category_show',
    'edit_func'   => 'b_wgarticle_category_edit',
    'template'    => 'wgarticle_block_category.tpl',
    'options'     => 'random|5|25|0',
];
// Article list
$modversion['blocks'][] = [
    'file'        => 'article.php',
    'name'        => _MI_WGARTICLE_ARTICLE_BLOCK_LIST,
    'description' => _MI_WGARTICLE_ARTICLE_BLOCK_LIST_DESC,
    'show_func'   => 'b_wgarticle_article_show',
    'edit_func'   => 'b_wgarticle_article_edit',
    'template'    => 'wgarticle_block_article.tpl',
    'options'     => 'list|5|25|0|default|default',
];
// Article last
$modversion['blocks'][] = [
    'file'        => 'article.php',
    'name'        => _MI_WGARTICLE_ARTICLE_BLOCK_LAST,
    'description' => _MI_WGARTICLE_ARTICLE_BLOCK_LAST_DESC,
    'show_func'   => 'b_wgarticle_article_show',
    'edit_func'   => 'b_wgarticle_article_edit',
    'template'    => 'wgarticle_block_article.tpl',
    'options'     => 'last|5|25|0',
];
// Article new
$modversion['blocks'][] = [
    'file'        => 'article.php',
    'name'        => _MI_WGARTICLE_ARTICLE_BLOCK_NEW,
    'description' => _MI_WGARTICLE_ARTICLE_BLOCK_NEW_DESC,
    'show_func'   => 'b_wgarticle_article_show',
    'edit_func'   => 'b_wgarticle_article_edit',
    'template'    => 'wgarticle_block_article.tpl',
    'options'     => 'new|5|25|0',
];
// Article random
$modversion['blocks'][] = [
    'file'        => 'article.php',
    'name'        => _MI_WGARTICLE_ARTICLE_BLOCK_RANDOM,
    'description' => _MI_WGARTICLE_ARTICLE_BLOCK_RANDOM_DESC,
    'show_func'   => 'b_wgarticle_article_show',
    'edit_func'   => 'b_wgarticle_article_edit',
    'template'    => 'wgarticle_block_article.tpl',
    'options'     => 'random|5|25|0',
];
// ------------------- Spotlight Blocks ------------------- //
// Category spotlight
$modversion['blocks'][] = [
    'file'        => 'category_spotlight.php',
    'name'        => _MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT,
    'description' => _MI_WGARTICLE_CATEGORY_BLOCK_SPOTLIGHT_DESC,
    'show_func'   => 'b_wgarticle_category_spotlight_show',
    'edit_func'   => 'b_wgarticle_category_spotlight_edit',
    'template'    => 'wgarticle_block_category_spotlight.tpl',
    'options'     => 'spotlight|5|25|0',
];
// Article spotlight
$modversion['blocks'][] = [
    'file'        => 'article_spotlight.php',
    'name'        => _MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT,
    'description' => _MI_WGARTICLE_ARTICLE_BLOCK_SPOTLIGHT_DESC,
    'show_func'   => 'b_wgarticle_article_spotlight_show',
    'edit_func'   => 'b_wgarticle_article_spotlight_edit',
    'template'    => 'wgarticle_block_article_spotlight.tpl',
    'options'     => 'spotlight|5|25|0',
];
// ------------------- Config ------------------- //
// ------------------- Group header: General ------------------- //
$modversion['config'][] = [
    'name'        => 'group_general',
    'title'       => '_MI_WGARTICLE_GROUP_GENERAL',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'group_header',
];
// Editor
\xoops_load('xoopseditorhandler');
$editorHandler = XoopsEditorHandler::getInstance();
$modversion['config'][] = [
    'name'        => 'editor',
    'title'       => '_MI_WGARTICLE_EDITOR',
    'description' => '_MI_WGARTICLE_EDITOR_DESC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => 'dhtml',
    'options'     => array_flip($editorHandler->getList()),
];
// max characters for truncating text
$modversion['config'][] = [
    'name'        => 'truncate_maxchar',
    'title'       => '_MI_WGARTICLE_TRUNCATE_MAXCHAR',
    'description' => '_MI_WGARTICLE_TRUNCATE_MAXCHAR_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 50,
];

// ------------------- Group header: upload ------------------- //
$modversion['config'][] = [
    'name'        => 'group_upload',
    'title'       => '_MI_WGARTICLE_GROUP_UPLOAD',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'group_header',
];
// create increment steps for file size
require_once __DIR__ . '/include/xoops_version.inc.php';
$iniPostMaxSize       = wgarticleReturnBytes(\ini_get('post_max_size'));
$iniUploadMaxFileSize = wgarticleReturnBytes(\ini_get('upload_max_filesize'));
$maxSize              = min($iniPostMaxSize, $iniUploadMaxFileSize);
if ($maxSize > 10000 * 1048576) {
    $increment = 500;
}
if ($maxSize <= 10000 * 1048576) {
    $increment = 200;
}
if ($maxSize <= 5000 * 1048576) {
    $increment = 100;
}
if ($maxSize <= 2500 * 1048576) {
    $increment = 50;
}
if ($maxSize <= 1000 * 1048576) {
    $increment = 10;
}
if ($maxSize <= 500 * 1048576) {
    $increment = 5;
}
if ($maxSize <= 100 * 1048576) {
    $increment = 2;
}
if ($maxSize <= 50 * 1048576) {
    $increment = 1;
}
$optionMaxsize = [];
$i = $increment;
while ($i * 1048576 <= $maxSize) {
    $optionMaxsize[$i . ' ' . _MI_WGARTICLE_SIZE_MB] = $i * 1048576;
    $i += $increment;
}
// Uploads : maxsize of image
$modversion['config'][] = [
    'name'        => 'maxsize_image',
    'title'       => '_MI_WGARTICLE_MAXSIZE_IMAGE',
    'description' => '_MI_WGARTICLE_MAXSIZE_IMAGE_DESC',
    'formtype'    => 'select',
    'valuetype'   => 'int',
    'default'     => 3145728,
    'options'     => $optionMaxsize,
];
// Uploads : mimetypes of image
$modversion['config'][] = [
    'name'        => 'mimetypes_image',
    'title'       => '_MI_WGARTICLE_MIMETYPES_IMAGE',
    'description' => '_MI_WGARTICLE_MIMETYPES_IMAGE_DESC',
    'formtype'    => 'select_multi',
    'valuetype'   => 'array',
    'default'     => ['image/gif', 'image/jpeg', 'image/png'],
    'options'     => ['bmp' => 'image/bmp','gif' => 'image/gif','pjpeg' => 'image/pjpeg', 'jpeg' => 'image/jpeg','jpg' => 'image/jpg','jpe' => 'image/jpe', 'png' => 'image/png'],
];
$modversion['config'][] = [
    'name'        => 'maxwidth_image',
    'title'       => '_MI_WGARTICLE_MAXWIDTH_IMAGE',
    'description' => '_MI_WGARTICLE_MAXWIDTH_IMAGE_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 800,
];
$modversion['config'][] = [
    'name'        => 'maxheight_image',
    'title'       => '_MI_WGARTICLE_MAXHEIGHT_IMAGE',
    'description' => '_MI_WGARTICLE_MAXHEIGHT_IMAGE_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 800,
];

// ------------------- Group header: UI ------------------- //
$modversion['config'][] = [
    'name'        => 'group_ui',
    'title'       => '_MI_WGARTICLE_GROUP_UI',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'group_header',
];
// User pager
$modversion['config'][] = [
    'name'        => 'userpager',
    'title'       => '_MI_WGARTICLE_USER_PAGER',
    'description' => '_MI_WGARTICLE_USER_PAGER_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 10,
];
// default sorting for articles
$modversion['config'][] = [
    'name'        => 'article_sort',
    'title'       => '_MI_WGARTICLE_SORT',
    'description' => '_MI_WGARTICLE_SORT_DESC',
    'formtype'    => 'select',
    'valuetype'   => 'int',
    'default'     => XoopsModules\Wgarticle\Constants::SORT_CREATED_DESC,
    'options'     => [
        \_MI_WGARTICLE_SORT_MODIFIED . ' ' . \_MI_WGARTICLE_SORT_ASCENDING => XoopsModules\Wgarticle\Constants::SORT_MODIFIED_ASC,
        \_MI_WGARTICLE_SORT_MODIFIED . ' ' . \_MI_WGARTICLE_SORT_DESCENDING => XoopsModules\Wgarticle\Constants::SORT_MODIFIED_DESC,
        \_MI_WGARTICLE_SORT_CREATED . ' ' . \_MI_WGARTICLE_SORT_ASCENDING => XoopsModules\Wgarticle\Constants::SORT_CREATED_ASC,
        \_MI_WGARTICLE_SORT_CREATED . ' ' . \_MI_WGARTICLE_SORT_DESCENDING => XoopsModules\Wgarticle\Constants::SORT_CREATED_DESC,
        \_MI_WGARTICLE_SORT_WEIGHT . ' ' . \_MI_WGARTICLE_SORT_ASCENDING => XoopsModules\Wgarticle\Constants::SORT_WEIGHT_ASC,
        \_MI_WGARTICLE_SORT_WEIGHT . ' ' . \_MI_WGARTICLE_SORT_DESCENDING => XoopsModules\Wgarticle\Constants::SORT_WEIGHT_DESC,
    ],
];
// Title on index page
$modversion['config'][] = [
    'name'        => 'index_title',
    'title'       => '_MI_WGARTICLE_INDEX_TITLE',
    'description' => '_MI_WGARTICLE_INDEX_TITLE_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => \_MI_WGARTICLE_NAME . ' - ' . \_MI_WGARTICLE_DESC,
];
// Show category list on index
$modversion['config'][] = [
    'name'        => 'show_cat_index',
    'title'       => '_MI_WGARTICLE_SHOW_CAT_INDEX',
    'description' => '_MI_WGARTICLE_SHOW_CAT_INDEX_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Show Breadcrumbs
$modversion['config'][] = [
    'name'        => 'show_breadcrumbs',
    'title'       => '_MI_WGARTICLE_SHOW_BREADCRUMBS',
    'description' => '_MI_WGARTICLE_SHOW_BREADCRUMBS_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Show copyright
$modversion['config'][] = [
    'name'        => 'show_copyright',
    'title'       => '_MI_WGARTICLE_SHOW_COPYRIGHT',
    'description' => '_MI_WGARTICLE_SHOW_COPYRIGHT_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Show copyright
$modversion['config'][] = [
    'name'        => 'show_module_name',
    'title'       => '_MI_WGARTICLE_SHOW_MODULE_NAME',
    'description' => '_MI_WGARTICLE_SHOW_MODULE_NAME_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// ------------------- Group header: others ------------------- //
$modversion['config'][] = [
    'name'        => 'group_others',
    'title'       => '_MI_WGARTICLE_GROUP_OTHERS',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'group_header',
];
// Admin pager
$modversion['config'][] = [
    'name'        => 'adminpager',
    'title'       => '_MI_WGARTICLE_ADMIN_PAGER',
    'description' => '_MI_WGARTICLE_ADMIN_PAGER_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 10,
];
// Show breadcrumb
$modversion['config'][] = [
    'name'        => 'use_categories',
    'title'       => '_MI_WGARTICLE_USE_CATEGORIES',
    'description' => '_MI_WGARTICLE_USE_CATEGORIES_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Use publish from/to ?
$modversion['config'][] = [
    'name'        => 'use_publish',
    'title'       => '_MI_WGARTICLE_USE_PUBLISH_FROMTO',
    'description' => '_MI_WGARTICLE_USE_PUBLISH_FROMTO_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
];
// Make tab clone visible?
$modversion['config'][] = [
    'name'        => 'displayTabClone',
    'title'       => '_MI_WGARTICLE_SHOW_TAB_CLONE',
    'description' => '',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Make tab feedback visible?
$modversion['config'][] = [
    'name'        => 'displayTabFeedback',
    'title'       => '_MI_WGARTICLE_SHOW_TAB_FEEDBACK',
    'description' => '',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Make Sample button visible?
$modversion['config'][] = [
    'name'        => 'displaySampleButton',
    'title'       => '_CO_WGARTICLE_SHOW_SAMPLE_BUTTON',
    'description' => '_CO_WGARTICLE_SHOW_SAMPLE_BUTTON_DESC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
];
// Maintained by
$modversion['config'][] = [
    'name'        => 'maintainedby',
    'title'       => '_MI_WGARTICLE_MAINTAINEDBY',
    'description' => '_MI_WGARTICLE_MAINTAINEDBY_DESC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => 'https://xoops.org/modules/newbb',
];
