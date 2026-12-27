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

$dirname       = \basename(\dirname(__DIR__));
$moduleHandler = \xoops_getHandler('module');
$xoopsModule   = XoopsModule::getByDirname($dirname);
$moduleInfo    = $moduleHandler->get($xoopsModule->getVar('mid'));
$sysPathIcon32 = $moduleInfo->getInfo('sysicons32');

require_once \dirname(__DIR__) . '/preloads/autoloader.php';
$helper = \XoopsModules\Wgarticle\Helper::getInstance();

$adminmenu[] = [
    'title' => \_MI_WGARTICLE_ADMENU1,
    'link' => 'admin/index.php',
    'icon' => 'assets/icons/32/dashboard.png',
];
if ($helper->getConfig('use_categories')) {
    $adminmenu[] = [
        'title' => \_MI_WGARTICLE_ADMENU2,
        'link' => 'admin/category.php',
        'icon' => 'assets/icons/32/category.png',
    ];
}
$adminmenu[] = [
    'title' => \_MI_WGARTICLE_ADMENU3,
    'link' => 'admin/article.php',
    'icon' => 'assets/icons/32/article.png',
];
$isSystemAdmin = \is_object($GLOBALS['xoopsUser']) && \in_array(1, $GLOBALS['xoopsUser']->getGroups());
if ($isSystemAdmin) {
    $adminmenu[] = [
        'title' => \_MI_WGARTICLE_ADMENU_PERM,
        'link' => 'admin/permission.php',
        'icon' => 'assets/icons/32/permission.png',
    ];
}
if ($helper->getConfig('displayTabClone')) {
    $adminmenu[] = [
        'title' => \_MI_WGARTICLE_ADMENU_CLONE,
        'link' => 'admin/clone.php',
        'icon' => 'assets/icons/32/clone.png',
    ];
}
if ($helper->getConfig('displayTabFeedback')) {
    $adminmenu[] = [
        'title' => \_MI_WGARTICLE_ADMENU_FB,
        'link' => 'admin/feedback.php',
        'icon' => 'assets/icons/32/feedback.png',
    ];
}
$adminmenu[] = [
    'title' => \_MI_WGARTICLE_ADMENU_ABOUT,
    'link' => 'admin/about.php',
    'icon' => 'assets/icons/32/about.png',
];
