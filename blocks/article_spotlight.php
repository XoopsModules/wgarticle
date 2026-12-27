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

use XoopsModules\Wgarticle;
use XoopsModules\Wgarticle\Helper;

require_once \XOOPS_ROOT_PATH . '/modules/wgarticle/include/common.php';

/**
 * Function show block
 * @param  $options
 * @return array
 */
function b_wgarticle_article_spotlight_show($options): array
{
    $block       = [];

    $limit           = $options[1];
    $lenghtTitle     = $options[2];

    $helper          = Helper::getInstance();
    $articleHandler  = $helper->getHandler('Article');
    $useCategories   = (bool)$helper->getConfig('use_categories');
    $categoryHandler = $helper->getHandler('Category');
    $categoryList    = $useCategories ? $categoryHandler->getCategoryList() : [];

    $crArticle = new \CriteriaCompo();
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    if (\count($options) > 0 && (int)$options[0] > 0) {
        $crArticle->add(new \Criteria('id', '(' . \implode(',', $options) . ')', 'IN'));
        $limit = 0;
    }

    $crArticle->setSort('id');
    $crArticle->setOrder('DESC');
    $crArticle->setLimit($limit);
    $articleAll = $articleHandler->getAll($crArticle);
    unset($crArticle);
    if (\count($articleAll) > 0) {
        foreach (\array_keys($articleAll) as $i) {
            $article = $articleAll[$i]->getValuesArticle($categoryList);
            /**
             * If you want to use the parameter for limits you have to adapt the line where it should be applied
             * e.g. change
             *     $block[$i]['title'] = $articleAll[$i]->getVar('art_title');
             * into
             *     $myTitle = $articleAll[$i]->getVar('art_title');
             *     if ($limit > 0) {
             *         $myTitle = \substr($myTitle, 0, (int)$limit);
             *     }
             *     $block[$i]['title'] =  $myTitle;
             */
            $block[$i]['id']          = $article['id'];
            $block[$i]['title']     = $article['title'];
            $block[$i]['slug']        = $article['slug'];
            $block[$i]['body_text']   = $article['body_text'];
            //$block[$i]['body_short']  = $utility::truncateHtml($block[$i]['body_text'], $lenghtTitle);
        }
    }

    $GLOBALS['xoopsTpl']->assign('wgarticle_url', \WGARTICLE_URL);

    return $block;

}

/**
 * Function edit block
 * @param  $options
 * @return string
 */
function b_wgarticle_article_spotlight_edit($options): string
{
    $helper = Helper::getInstance();
    $articleHandler = $helper->getHandler('Article');
    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
    $form = \_MB_WGARTICLE_DISPLAY_SPOTLIGHT . ' : ';
    $form .= "<input type='hidden' name='options[0]' value='".$options[0]."' >";
    $form .= "<input type='text' name='options[1]' size='5' maxlength='255' value='" . $options[1] . "' >&nbsp;<br>";
    $form .= \_MB_WGARTICLE_TITLE_LENGTH . " : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    $crArticle = new \CriteriaCompo();
    $crArticle->add(new \Criteria('id', 0, '!='));
    $crArticle->setSort('id');
    $crArticle->setOrder('ASC');
    $articleAll = $articleHandler->getAll($crArticle);
    unset($crArticle);
    $form .= \_MB_WGARTICLE_ARTICLE_TO_DISPLAY . "<br><select name='options[]' multiple='multiple' size='5'>";
    $form .= "<option value='0' " . (!\in_array(0, $options) && !\in_array('0', $options) ? '' : "selected='selected'") . '>' . \_MB_WGARTICLE_ALL_ARTICLE . '</option>';
    foreach (\array_keys($articleAll) as $i) {
        $art_id = $articleAll[$i]->getVar('id');
        $artTitle = \htmlspecialchars((string)$articleAll[$i]->getVar('title'), ENT_QUOTES | ENT_HTML5);
        $form .= "<option value='" . $art_id . "' " . (!\in_array($art_id, $options) ? '' : "selected='selected'") . '>' . $artTitle . '</option>';
    }
    $form .= '</select>';

    return $form;

}
