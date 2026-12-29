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

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Wgarticle;


/**
 * search callback functions
 *
 * @param $queryarray
 * @param $andor
 * @param $limit
 * @param $offset
 * @param $userid
 * @return array $itemIds
 */
function wgarticle_search($queryarray, $andor, $limit, $offset, $userid): array
{
    $ret = [];
    $helper            = \XoopsModules\Wgarticle\Helper::getInstance();
    $categoryHandler   = $helper->getHandler('Category');
    $permissionHandler = $helper->getHandler('Permission');

    // search in table category
    // search keywords
    $elementCount = 0;

    if (\is_array($queryarray)) {
        $elementCount = \count($queryarray);
    }
    if ($elementCount > 0) {
        $crKeywords = new \CriteriaCompo();
        for ($i = 0; $i  <  $elementCount; $i++) {
            $crKeyword = new \CriteriaCompo();
            $crKeyword->add(new \Criteria('name', '%' . $queryarray[$i] . '%', 'LIKE'), 'OR');
            $crKeywords->add($crKeyword, $andor);
            unset($crKeyword);
        }
    }
    // search user(s)
    if ($userid && \is_array($userid)) {
        $userid = array_map('\intval', $userid);
        $crUser = new \CriteriaCompo();
        $crUser->add(new \Criteria('submitter', '(' . \implode(',', $userid) . ')', 'IN'), 'OR');
    } elseif (is_numeric($userid) && $userid > 0) {
        $crUser = new \CriteriaCompo();
        $crUser->add(new \Criteria('submitter', $userid), 'OR');
    }
    $crSearch = new \CriteriaCompo();
    if (isset($crKeywords)) {
        $crSearch->add($crKeywords);
    }
    if (isset($crUser)) {
        $crSearch->add($crUser);
    }
    $crSearch->setStart($offset);
    $crSearch->setLimit($limit);
    $crSearch->setSort('date_modified');
    $crSearch->setOrder('DESC');
    $categoryAll = $categoryHandler->getAll($crSearch);
    foreach (\array_keys($categoryAll) as $i) {
        if ($permissionHandler->getPermCategoryView($i)) {
            $ret[] = [
                'image' => 'assets/icons/16/category.png',
                'link' => 'category.php?op=show&id=' . $categoryAll[$i]->getVar('id'),
                'title' => $categoryAll[$i]->getVar('name'),
                'time' => $categoryAll[$i]->getVar('date_modified')
            ];
        }
    }
    unset($crKeywords);
    unset($crKeyword);
    unset($crUser);
    unset($crSearch);

    // search in table article
    // search keywords
    $elementCount = 0;
    $articleHandler = $helper->getHandler('Article');
    if (\is_array($queryarray)) {
        $elementCount = \count($queryarray);
    }
    if ($elementCount > 0) {
        $crKeywords = new \CriteriaCompo();
        for ($i = 0; $i  <  $elementCount; $i++) {
            $crKeyword = new \CriteriaCompo();
            $crKeyword->add(new \Criteria('title', '%' . $queryarray[$i] . '%', 'LIKE'), 'OR');
            $crKeyword->add(new \Criteria('body', '%' . $queryarray[$i] . '%', 'LIKE'), 'OR');
            $crKeywords->add($crKeyword, $andor);
            unset($crKeyword);
        }
    }
    // search user(s)
    if ($userid && \is_array($userid)) {
        $userid = array_map('\intval', $userid);
        $crUser = new \CriteriaCompo();
        $crUser->add(new \Criteria('submitter', '(' . \implode(',', $userid) . ')', 'IN'), 'OR');
    } elseif (is_numeric($userid) && $userid > 0) {
        $crUser = new \CriteriaCompo();
        $crUser->add(new \Criteria('submitter', $userid), 'OR');
    }
    $crSearch = new \CriteriaCompo();
    if (isset($crKeywords)) {
        $crSearch->add($crKeywords);
    }
    if (isset($crUser)) {
        $crSearch->add($crUser);
    }
    $crSearch->setStart($offset);
    $crSearch->setLimit($limit);
    $crSearch->setSort('date_modified');
    $crSearch->setOrder('DESC');
    $articleAll = $articleHandler->getAll($crSearch);
    foreach (\array_keys($articleAll) as $i) {
        if ($permissionHandler->getPermArticleView($articleAll[$i]->getVar('catid'))) {
            $ret[] = [
                'image'  => 'assets/icons/16/article.png',
                'link'   => 'article.php?op=show&id=' . $articleAll[$i]->getVar('id'),
                'title'  => $articleAll[$i]->getVar('title'),
                'time'   => $articleAll[$i]->getVar('date_modified')
            ];
        }
    }
    unset($crKeywords);
    unset($crUser);
    unset($crSearch);

    return $ret;

}
