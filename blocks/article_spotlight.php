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

    $helper          = Helper::getInstance();
    $articleHandler  = $helper->getHandler('Article');
    $useCategories   = (bool)$helper->getConfig('use_categories');
    $categoryHandler = $helper->getHandler('Category');
    $categoryList    = $useCategories ? $categoryHandler->getCategoryList() : [];

    $sysUtility = new \Xoops\ModuleTools\Common\SysUtility();

    $limit           = $options[1];
    $lengthTitle     = $options[2];
    $lengthBody      = $options[3];
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    $artId = (int)$options[0];
    if (0 === $artId) {
        return [];
    }

    $articleObj = $articleHandler->get($artId);
    if (!is_object($articleObj)) {
        return [];
    }
    $article = $articleObj->getValuesArticle($categoryList);
    $block[$artId]['id']         = $article['id'];
    $block[$artId]['title']      = $lengthTitle > 0 ? $sysUtility::truncateHtml($article['title'], $lengthTitle) : $article['title'];
    $block[$artId]['slug']       = $article['slug'];
    $block[$artId]['body_text']  = $article['body_text'];
    $block[$artId]['body_short'] = $lengthBody > 0 ? $sysUtility::truncateHtml($block[$i]['body_text'], $lengthBody) : $article['body_text'];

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
    $form .= \_MB_WGARTICLE_LENGTH_TITLE . "* : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";
    $form .= \_MB_WGARTICLE_LENGTH_BODY . "* : <input type='text' name='options[3]' size='5' maxlength='255' value='" . $options[3] . "' ><br><br>";
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    $crArticle = new \CriteriaCompo();
    $crArticle->add(new \Criteria('id', 0, '!='));
    $crArticle->setSort('id');
    $crArticle->setOrder('ASC');
    $articleAll = $articleHandler->getAll($crArticle);
    unset($crArticle);
    $form .= \_MB_WGARTICLE_ARTICLE_TO_DISPLAY . "<br><select name='options[]' size='5'>";
    $form .= "<option value='0' " . (!\in_array(0, $options) && !\in_array('0', $options) ? '' : "selected='selected'") . '> </option>';
    foreach (\array_keys($articleAll) as $i) {
        $art_id = $articleAll[$i]->getVar('id');
        $artTitle = \htmlspecialchars((string)$articleAll[$i]->getVar('title'), ENT_QUOTES | ENT_HTML5);
        $form .= "<option value='" . $art_id . "' " . (!\in_array($art_id, $options) ? '' : "selected='selected'") . '>' . $artTitle . '</option>';
    }
    $form .= '</select>';

    $form .= "<br><small>*) " . \_MB_WGARTICLE_LENGTH_INFO . "</small><br><br>";

    return $form;

}
