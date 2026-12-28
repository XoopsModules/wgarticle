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
$GLOBALS['xoopsOption']['template_main'] = 'wgarticle_index.tpl';
require_once \XOOPS_ROOT_PATH . '/header.php';

$start = Request::getInt('start');
$limit = Request::getInt('limit', $helper->getConfig('userpager'));
$GLOBALS['xoopsTpl']->assign('start', $start);
$GLOBALS['xoopsTpl']->assign('limit', $limit);

// get preferences
$artUsePublish  = (bool)$helper->getConfig('use_publish');
$useCategories  = (bool)$helper->getConfig('use_categories');
$artSortDefault = (int)$helper->getConfig('article_sort');

$GLOBALS['xoopsTpl']->assign('use_categories', $useCategories);
$GLOBALS['xoopsTpl']->assign('show_cat_index', (bool)$helper->getConfig('show_cat_index'));
$GLOBALS['xoopsTpl']->assign('index_title', (string)$helper->getConfig('index_title'));

// Define Stylesheet
$GLOBALS['xoTheme']->addStylesheet($style, null);
// Keywords
$keywords = [];

// Breadcrumbs
if ((bool)$helper->getConfig('show_module_name')) {
    $xoBreadcrumbs[] = ['title' => \_MD_WGARTICLE_INDEX];
}

$categoryCount = 0;
if ($useCategories) {
    $categoryCount = $categoryHandler->getCountCategory();
    if ($categoryCount > 0) {
        $start = Request::getInt('start');
        $limit = Request::getInt('limit', $helper->getConfig('userpager'));
        $categoryAll = $categoryHandler->getAllCategory($start, $limit);
        // Get All Category
        $category_list = [];
        $categoryCount = 0;
        foreach (\array_keys($categoryAll) as $i) {
            if ($permissionHandler->getPermCategoryView($i)) {
                $categoryCount++;
                if ($categoryCount >= $start && $categoryCount < $limit) {
                    $category_list[] = $categoryAll[$i]->getValuesCategory();
                    $keywords[] = $categoryAll[$i]->getVar('name');
                }
            }
        }
        $GLOBALS['xoopsTpl']->assign('category_list', $category_list);
        unset($category);
        // Display Navigation
        if ($categoryCount > $limit) {
            require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
            $pagenav = new \XoopsPageNav($categoryCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
            $GLOBALS['xoopsTpl']->assign('pagenav_cat', $pagenav->renderNav());
        }
        $GLOBALS['xoopsTpl']->assign('lang_thereare', \sprintf(\_MD_WGARTICLE_INDEX_THEREARE, $categoryCount));
    }
}

$GLOBALS['xoopsTpl']->assign('categoryCount', $categoryCount);

$showCopyright  = (bool)$helper->getConfig('show_copyright');
$GLOBALS['xoopsTpl']->assign('show_wgarticle_copyright', $showCopyright);

// Table Articles with last articles
$crArticle = new \CriteriaCompo();
// show only if publish from/to is activated and now is between publish from and to
if ($artUsePublish) {
    $crArticle->add(new \Criteria('date_publish_from', time(), '<='));
    $crArticle->add(new \Criteria('date_publish_to', time(), '>='));
}
//show only if status = online
$crArticle->add(new \Criteria('status', Constants::STATUS_ONLINE));
$articleCount = $articleHandler->getCount($crArticle);
$GLOBALS['xoopsTpl']->assign('articleCount', $articleCount);
if ($articleCount > 0) {
    $categoryList = $useCategories ? $categoryHandler->getCategoryList() : [];
    $start = Request::getInt('start');
    $limit = Request::getInt('limit', $helper->getConfig('userpager'));
    $artSort = $articleHandler->getArticleSortByValue($artSortDefault);
    $crArticle->setSort($artSort['sort']);
    $crArticle->setOrder($artSort['order']);
    $articleAll = $articleHandler->getAll($crArticle);
    // Get All Article
    $article_list = [];
    $articleCount = 0;
    foreach (\array_keys($articleAll) as $i) {
        if ($permissionHandler->getPermArticleView($i)) {
            $articleCount++;
            if ($articleCount >= $start && $articleCount < $limit) {
                $article_list[] = $articleAll[$i]->getValuesArticle($categoryList);
                $keywords[] = $articleAll[$i]->getVar('title');
            }
        }
    }
    $GLOBALS['xoopsTpl']->assign('article_list', $article_list);
    unset($article);
    // Display Navigation
    if ($articleCount > $limit) {
        require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
        $pagenav = new \XoopsPageNav($articleCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
        $GLOBALS['xoopsTpl']->assign('pagenav_art', $pagenav->renderNav());
    }
    $GLOBALS['xoopsTpl']->assign('lang_thereare', \sprintf(\_MD_WGARTICLE_INDEX_THEREARE, $articleCount));
}
// Meta keywords
wgarticleMetaKeywords($helper->getConfig('keywords') . ', ' . \implode(',', $keywords));
unset($keywords);
require_once __DIR__ . '/footer.php';
