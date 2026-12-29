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

use Xmf\Request;
use XoopsModules\Wgarticle\Constants;

require_once __DIR__ . '/header.php';

// get list of all module admins
$moduleId = $GLOBALS['xoopsModule']->mid();

$permHandler  = xoops_getHandler('groupperm');
$groupHandler = xoops_getHandler('group');

$criteria = new CriteriaCompo();
$criteria->add(new Criteria('gperm_name', 'module_admin'));
$criteria->add(new Criteria('gperm_modid', 1));
$criteria->add(new Criteria('gperm_itemid', $moduleId));

$permissions = $permHandler->getObjects($criteria);

$adminGroups = [];
foreach ($permissions as $permission) {
    $groupId = (int)$permission->getVar('gperm_groupid');
    $group = $groupHandler->get($groupId);
    if ($group) {
        $adminGroups[$groupId] = $group->getVar('name');
    }
}
$GLOBALS['xoopsTpl']->assign('groups_module_admins', $adminGroups);

// only system admins have the permission to change permissions for this module
$isSystemAdmin = \is_object($GLOBALS['xoopsUser']) && \in_array(1, $GLOBALS['xoopsUser']->getGroups());
if (!$isSystemAdmin) {
    \redirect_header('index.php', 3, \_NOPERM);
}

// Template Index
$templateMain = 'wgarticle_admin_permission.tpl';
$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('permission.php'));

$op = Request::getCmd('op', 'global');

$useCategories = (bool)$helper->getConfig('use_categories');

// Get Form
require_once \XOOPS_ROOT_PATH . '/class/xoopsform/grouppermform.php';
\xoops_load('XoopsFormLoader');
$permTableForm = new \XoopsSimpleForm('', 'fselperm', 'permission.php', 'post');
$formSelect = new \XoopsFormSelect('', 'op', $op);
$formSelect->setExtra('onchange="document.fselperm.submit()"');
$formSelect->addOption('global', \_AM_WGARTICLE_PERMISSIONS_GLOBAL);
if ($useCategories) {
    $formSelect->addOption('category', \_AM_WGARTICLE_PERMISSIONS_CATEGORIES);
    $formSelect->addOption('view_category', sprintf(\_AM_WGARTICLE_PERMISSIONS_VIEW_DESC, \_MD_WGARTICLE_CATEGORIES));
    //$formSelect->addOption('approve_catarticle', sprintf(\_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC, \_MD_WGARTICLE_ARTICLES));
    $formSelect->addOption('submit_catarticle', sprintf(\_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC, \_MD_WGARTICLE_ARTICLES));
    $formSelect->addOption('view_catarticle', sprintf(\_AM_WGARTICLE_PERMISSIONS_VIEW_DESC, \_MD_WGARTICLE_ARTICLES));
} else {
    $formSelect->addOption('article', \_AM_WGARTICLE_PERMISSIONS_ARTICLES);
}
$permTableForm->addElement($formSelect);
$permTableForm->display();
switch ($op) {
    case 'global':
    default:
        $formTitle   = \_AM_WGARTICLE_PERMISSIONS_GLOBAL;
        $permName    = 'wgarticle_global';
        $permDesc    = \_AM_WGARTICLE_PERMISSIONS_GLOBAL_DESC;
        $globalPerms = [
            Constants::PERM_GLOBAL_APPROVE => \_AM_WGARTICLE_PERMISSIONS_GLOBAL_APPROVE,
            Constants::PERM_GLOBAL_SUBMIT  => \_AM_WGARTICLE_PERMISSIONS_GLOBAL_SUBMIT,
            Constants::PERM_GLOBAL_VIEW    => \_AM_WGARTICLE_PERMISSIONS_GLOBAL_VIEW ];
        break;
    case 'approve_catarticle':
        $formTitle = \_AM_WGARTICLE_PERMISSIONS_APPROVE;
        $permName  = 'wgarticle_approve_catarticle';
        $permDesc  = sprintf(\_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC, \_MD_WGARTICLE_ARTICLES);
        $handler   = $helper->getHandler('Category');
        break;
    case 'submit_catarticle':
        $formTitle = \_AM_WGARTICLE_PERMISSIONS_SUBMIT;
        $permName  = 'wgarticle_submit_catarticle';
        $permDesc  = sprintf(\_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC, \_MD_WGARTICLE_ARTICLES);
        $handler   = $helper->getHandler('Category');
        break;
    case 'view_catarticle':
        $formTitle = \_AM_WGARTICLE_PERMISSIONS_VIEW;
        $permName  = 'wgarticle_view_catarticle';
        $permDesc  = sprintf(\_AM_WGARTICLE_PERMISSIONS_VIEW_DESC, \_MD_WGARTICLE_ARTICLES);
        $handler   = $helper->getHandler('Category');
        break;
    case 'view_category':
        $formTitle = \_AM_WGARTICLE_PERMISSIONS_VIEW;
        $permName  = 'wgarticle_view_category';
        $permDesc  = sprintf(\_AM_WGARTICLE_PERMISSIONS_VIEW_DESC, \_MD_WGARTICLE_CATEGORIES);
        $handler   = $helper->getHandler('Category');
        break;
    case 'category':
        $formTitle   = \_AM_WGARTICLE_PERMISSIONS_CATEGORIES;
        $permName    = 'wgarticle_submit_category';
        $permDesc    = \_AM_WGARTICLE_PERMISSIONS_CATEGORIES_DESC;
        $globalPerms = [
            //Constants::PERM_CATEGORY_APPROVE => sprintf(\_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC, \_MD_WGARTICLE_CATEGORIES),
            Constants::PERM_CATEGORY_SUBMIT  => sprintf(\_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC, \_MD_WGARTICLE_CATEGORIES)
        ];
        break;
    case 'article':
        $formTitle   = \_AM_WGARTICLE_PERMISSIONS_ARTICLES;
        $permName    = 'wgarticle_article';
        $permDesc    = \_AM_WGARTICLE_PERMISSIONS_ARTICLES_DESC;
        $globalPerms = [
            //Constants::PERM_ARTICLE_APPROVE => sprintf(\_AM_WGARTICLE_PERMISSIONS_APPROVE_DESC, \_MD_WGARTICLE_ARTICLES),
            Constants::PERM_ARTICLE_SUBMIT  => sprintf(\_AM_WGARTICLE_PERMISSIONS_SUBMIT_DESC, \_MD_WGARTICLE_ARTICLES),
            Constants::PERM_ARTICLE_VIEW  => sprintf(\_AM_WGARTICLE_PERMISSIONS_VIEW_DESC, \_MD_WGARTICLE_ARTICLES)
        ];
        break;
}
$moduleId = $xoopsModule->getVar('mid');
$permform = new \XoopsGroupPermForm($formTitle, $moduleId, $permName, $permDesc, 'admin/permission.php');
$permFound = false;
if ('global' === $op || 'category' === $op || 'article' === $op) {
    foreach ($globalPerms as $gPermId => $gPermName) {
        $permform->addItem($gPermId, $gPermName);
    }
    $GLOBALS['xoopsTpl']->assign('form', $permform->render());
    $permFound = true;
}
if ('view_category' === $op || 'approve_catarticle' === $op || 'submit_catarticle' === $op || 'view_catarticle' === $op) {
    $categoryCount = $categoryHandler->getCountCategory();
    if ($categoryCount > 0) {
        $categoryAll = $categoryHandler->getAllCategory();
        foreach (\array_keys($categoryAll) as $i) {
            $permform->addItem($categoryAll[$i]->getVar('id'), $categoryAll[$i]->getVar('name'));
        }
        $GLOBALS['xoopsTpl']->assign('form', $permform->render());
    }
    $permFound = true;
}

unset($permform);
if (true !== $permFound) {
    \redirect_header('permission.php', 3, \_AM_WGARTICLE_NO_PERMISSIONS_SET);
    exit();
}
require_once __DIR__ . '/footer.php';
