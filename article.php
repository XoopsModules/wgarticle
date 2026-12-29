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
$GLOBALS['xoopsOption']['template_main'] = 'wgarticle_article.tpl';
require_once \XOOPS_ROOT_PATH . '/header.php';

$op    = Request::getCmd('op', 'list');
$artId = $articleHandler->getArticleId(Request::getInt('id'), Request::getString('article'));
$catId = $categoryHandler->getCategoryId(0, Request::getString('category'));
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
// single item or not
$GLOBALS['xoopsTpl']->assign('show_item', $artId > 0);

$useCategories = (bool)$helper->getConfig('use_categories');
$categoryList  = $useCategories ? $categoryHandler->getCategoryList() : [];
// Breadcrumbs
if ($catId > 0) {
    $xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_CATEGORIES, 'link' => 'category.php'];
    if (in_array($catId, $categoryList)) {
        $xoBreadcrumbs[] = ['title' => $categoryList[$catId]->getVar('name')];
    } else {
        $xoBreadcrumbs[] = ['title' => _MD_WGARTICLE_INVALID_CATID];
    }
}
$xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_ARTICLE_LIST];

$artUsePublish = (bool)$helper->getConfig('use_publish');

$crArticle = new \CriteriaCompo();
if ($artId > 0) {
    $crArticle->add(new \Criteria('id', $artId));
}
if ($catId > 0) {
    $crArticle->add(new \Criteria('catid', $catId));
}
// show only if publish from/to is activated and now is between publish from and to
if ($artUsePublish) {
    $crArticle->add(new \Criteria('date_publish_from', time(), '<='));
    $crArticle->add(new \Criteria('date_publish_to', time(), '>='));
}
//show only if status = online
$crArticle->add(new \Criteria('status', Constants::STATUS_ONLINE));
$articleCount = $articleHandler->getCount($crArticle);
$GLOBALS['xoopsTpl']->assign('articleCount', $articleCount);
if (0 === $artId) {
    $crArticle->setStart($start);
    $crArticle->setLimit($limit);
}
$articleAll = $articleHandler->getAll($crArticle);
if ($articleCount > 0) {
    $showModuleName = (bool)$helper->getConfig('show_module_name');
    $showCopyright  = (bool)$helper->getConfig('show_copyright');
    $categoryList  = [];
    $permCatSubmit = true;
    $permCatView   = true;
    if ($useCategories) {
        $permCatSubmit = $permissionHandler->getPermCategorySubmit();
    }
    $articleList = [];
    $artTitle = '';
    // Get All Article
    foreach (\array_keys($articleAll) as $i) {
        $permArtView = $permissionHandler->getPermArticleView($articleAll[$i]->getVar('catid'));
        if ($useCategories) {
            $permCatView = $permissionHandler->getPermCategoryView($articleAll[$i]->getVar('catid'));
            $permView = $permArtView && $permCatView;
        } else {
            $permView = $permArtView;
        }
        if ($permView) {
            $permArtSubmit = $permissionHandler->getPermArticleSubmit($articleAll[$i]->getVar('catid'));
            $articleList[$i] = $articleAll[$i]->getValuesArticle($categoryList);
            $articleList[$i]['perm_submit'] = $permArtSubmit;
            $artTitle = $articleAll[$i]->getVar('title');
            $keywords[$i] = $artTitle;
        }
    }
    $GLOBALS['xoopsTpl']->assign('article_list', $articleList);
    unset($articleList);
    // Display Navigation
    if ($articleCount > $limit) {
        require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
        $pagenav = new \XoopsPageNav($articleCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
        $GLOBALS['xoopsTpl']->assign('pagenav_art', $pagenav->renderNav());
    }
    if ('show' == $op && '' != $artTitle) {
        $xoops_pagetitle = $artTitle;
        if ($showModuleName) {
            $xoops_pagetitle .= ' - ' . $GLOBALS['xoopsModule']->getVar('name');
        }
        $GLOBALS['xoopsTpl']->assign('xoops_pagetitle', \strip_tags($xoops_pagetitle));
    }
    $GLOBALS['xoopsTpl']->assign('show_wgarticle_copyright', $showCopyright);

}

// Meta keywords
wgarticleMetaKeywords($helper->getConfig('keywords') . ', ' . \implode(',', $keywords));
unset($keywords);

require_once __DIR__ . '/footer.php';
