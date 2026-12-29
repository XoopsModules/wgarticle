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
require_once \XOOPS_ROOT_PATH . '/header.php';
$artId = Request::getInt('id');
// Define Stylesheet
$GLOBALS['xoTheme']->addStylesheet($style, null);
if (0 == $artId) {
    \redirect_header(\WGARTICLE_URL . '/index.php', 2, \_MD_WGARTICLE_INVALID_PARAM);
}
// Get Instance of Handler
$articleHandler    = $helper->getHandler('Article');
$permissionHandler = $helper->getHandler('Permission');

// Verify that the article is published
$articleObj = $articleHandler->get($artId);
if (!\is_object($articleObj)) {
    \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
}
if (!$permissionHandler->getPermArticleView($articleObj->getVar('catid'))) {
    \redirect_header('index.php', 3, \_MD_WGARTICLE_NO_PERM);
}

$useCategories = (bool)$helper->getConfig('use_categories');
$categoryList  = $useCategories ? $categoryHandler->getCategoryList() : [];
$articleList = $articleObj->getValuesArticle($categoryList);
$GLOBALS['xoopsTpl']->append('article_list', $articleList);

$GLOBALS['xoopsTpl']->assign('xoops_sitename', $GLOBALS['xoopsConfig']['sitename']);
$GLOBALS['xoopsTpl']->assign('xoops_pagetitle', \strip_tags($articleObj->getVar('title') . ' - ' . \_MD_WGARTICLE_PRINT . ' - ' . $GLOBALS['xoopsModule']->getVar('name')));
$GLOBALS['xoopsTpl']->display('db:wgarticle_article_print.tpl');
