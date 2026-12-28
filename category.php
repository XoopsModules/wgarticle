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
use XoopsModules\Wgarticle;

require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'wgarticle_category.tpl';
require_once \XOOPS_ROOT_PATH . '/header.php';

$useCategories = (bool)$helper->getConfig('use_categories');
if (!$useCategories) {
    die;
}

$op    = Request::getCmd('op', 'list');
$catId = $categoryHandler->getCategoryId(Request::getInt('id'), Request::getString('category'));
$start = Request::getInt('start');
$limit = Request::getInt('limit', $helper->getConfig('userpager'));
$GLOBALS['xoopsTpl']->assign('start', $start);
$GLOBALS['xoopsTpl']->assign('limit', $limit);

// Define Stylesheet
$GLOBALS['xoTheme']->addStylesheet($style, null);
// Keywords
$keywords = [];
// Breadcrumbs
$xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_INDEX, 'link' => 'index.php'];
$categoryList  = $categoryHandler->getCategoryList();
if ($catId > 0) {
    $xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_CATEGORIES, 'link' => 'category.php'];
    if (in_array($catId, $categoryList)) {
        $xoBreadcrumbs[] = ['title' => $categoryList[$catId]->getVar('name')];
    } else {
        $xoBreadcrumbs[] = ['title' => _MD_WGARTICLE_INVALID_CATID];
    }
} else {
    $xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_CATEGORIES];
}
// show single category or not
$GLOBALS['xoopsTpl']->assign('show_item', $catId > 0);

// Permissions
$permSubmit = $permissionHandler->getPermCategorySubmit();
$GLOBALS['xoopsTpl']->assign('perm_submit', $permSubmit);

$crCategory = new \CriteriaCompo();
if ($catId > 0) {
    $crCategory->add(new \Criteria('id', $catId));
}
$categoryCount = $categoryHandler->getCount($crCategory);
$GLOBALS['xoopsTpl']->assign('categoryCount', $categoryCount);
if (0 === $catId) {
    $crCategory->setStart($start);
    $crCategory->setLimit($limit);
}
$categoryAll = $categoryHandler->getAll($crCategory);
if ($categoryCount > 0) {
    $categoryList = [];
    $catName = '';
    // Get All Category
    foreach (\array_keys($categoryAll) as $i) {
        if ($permissionHandler->getPermCategoryView($i)) {
            $categoryList[$i] = $categoryAll[$i]->getValuesCategory();
            $catName = $categoryAll[$i]->getVar('name');
            $keywords[$i] = $catName;
        }
    }
    $GLOBALS['xoopsTpl']->assign('category_list', $categoryList);
    unset($categoryList);
    // Display Navigation
    if ($categoryCount > $limit) {
        require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
        $pagenav = new \XoopsPageNav($categoryCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
        $GLOBALS['xoopsTpl']->assign('pagenav_cat', $pagenav->renderNav());
    }
    if ('show' == $op && '' != $catName) {
        $GLOBALS['xoopsTpl']->assign('xoops_pagetitle', \strip_tags($catName . ' - ' . $GLOBALS['xoopsModule']->getVar('name')));
    }
}

// Meta keywords
wgarticleMetaKeywords($helper->getConfig('keywords') . ', ' . \implode(',', $keywords));
unset($keywords);

require_once __DIR__ . '/footer.php';
