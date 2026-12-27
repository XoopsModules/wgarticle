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
use XoopsModules\Wgarticle\{
    Helper,
    Constants
};


require_once \XOOPS_ROOT_PATH . '/modules/wgarticle/include/common.php';

/**
 * Function show block
 * @param  $options
 * @return array
 */
function b_wgarticle_article_show($options): array
{
    $sysUtility = new \Xoops\ModuleTools\Common\SysUtility();

    $helper      = Helper::getInstance();
    $block       = [];
    $typeBlock   = $options[0];
    $limit       = $options[1];
    $lengthTitle = $options[2];
    $lengthBody  = $options[3];
    $blockstyle  = $options[4];
    $sortBy      = $options[5];

    $articleHandler  = $helper->getHandler('Article');
    $useCategories   = (bool)$helper->getConfig('use_categories');
    $categoryHandler = $helper->getHandler('Category');
    $categoryList    = $useCategories ? $categoryHandler->getCategoryList() : [];

    $crArticle = new \CriteriaCompo();
    switch ($sortBy) {
        case 'weight_asc':
        case 'weight_desc':
        default:
            $crArticle->setSort('weight');
            break;
        case 'datecreated_asc':
        case 'datecreated_desc':
            $crArticle->setSort('date_modified');
            break;
        case 'datemodified_asc':
        case 'datemodified_desc':
            $crArticle->setSort('date_modified');
            break;
    }
    switch ($sortBy) {
        case 'weight_asc':
        case 'datecreated_asc':
        case 'datemodified_asc':
            $crArticle->setOrder('ASC');
            break;
        case 'weight_desc':
        default:
            $crArticle->setOrder('DESC');
            break;
    }

    $crArticle->setLimit($limit);
    $articleAll = $articleHandler->getAll($crArticle);
    unset($crArticle);
    if (\count($articleAll) > 0) {
        foreach (\array_keys($articleAll) as $i) {
            $article = $articleAll[$i]->getValuesArticle($categoryList);
            $block[$i]['id']         = $article['id'];
            $block[$i]['title']      = $lengthTitle > 0 ? $sysUtility::truncateHtml($article['title'], $lengthTitle) : $article['title'];
            $block[$i]['slug']       = $article['slug'];
            $block[$i]['body_text']  = $article['body_text'];
            $block[$i]['body_short'] = $lengthBody > 0 ? $sysUtility::truncateHtml($block[$i]['body_text'], $lengthBody) : $article['body_text'];
            $block[$i]['image']      = $article['image'];
            $imagePos = match((int)$article['image_pos']) {
                Constants::IMAGE_POS_LEFT => 'left',
                Constants::IMAGE_POS_RIGHT => 'right',
                Constants::IMAGE_POS_BOTTOM => 'bottom',
                default => 'top'
            };
            $block[$i]['image_pos']  = $imagePos;
        }
    }

    $GLOBALS['xoopsTpl']->assign('blockstyle', $blockstyle);
    $GLOBALS['xoopsTpl']->assign('wgarticle_url', \WGARTICLE_URL);
    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);

    return $block;

}

/**
 * Function edit block
 * @param  $options
 * @return string
 */
function b_wgarticle_article_edit($options): string
{
    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
    $form = \_MB_WGARTICLE_DISPLAY . ' : ';
    $form .= "<input type='hidden' name='options[0]' value='".$options[0]."' >";

    $form .= "<input type='text' name='options[1]' size='5' maxlength='255' value='" . $options[1] . "' >&nbsp;<br>";

    $form .= \_MB_WGARTICLE_LENGTH_TITLE . "* : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";

    $form .= \_MB_WGARTICLE_LENGTH_BODY . "* : <input type='text' name='options[3]' size='5' maxlength='255' value='" . $options[3] . "' ><br><br>";

    $blockStyle = $options[4];
    $form .= \_MB_WGARTICLE_BSTYLE.":&nbsp;&nbsp;<select name='options[4]' size='5'>";
    $form .= "<option value='default' " . ( 'default' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_DEFAULT . '</option>';
    $form .= "<option value='1card' " . ( '1card' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_1CARD . '</option>';
    $form .= "<option value='2cards' " . ( '2cards' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_2CARDS . '</option>';
    $form .= "<option value='3cards' " . ( '3cards' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_3CARDS . '</option>';
    $form .= "<option value='4cards' " . ( '4cards' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_4CARDS . '</option>';
    $form .= "<option value='6cards' " . ( '6cards' === $blockStyle ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSTYLE_6CARDS . '</option>';
    $form .= '</select><br /><br />';

    $currSortBy = $options[5];
    $form .= \_MB_WGARTICLE_BSORTBY.":&nbsp;&nbsp;<select name='options[5]' size='7'>";
    $form .= "<option value='default' " . ( 'default' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_DEFAULT . '</option>';
    $form .= "<option value='weight_asc' " . ( 'weight_asc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_WEIGHT_ASC . '</option>';
    $form .= "<option value='weight_desc' " . ( 'weight_desc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_WEIGHT_DESC . '</option>';
    $form .= "<option value='datecreated_asc' " . ( 'datecreated_asc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_DATECREATED_ASC . '</option>';
    $form .= "<option value='datecreated_desc' " . ( 'datecreated_desc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_DATECREATED_DESC . '</option>';
    $form .= "<option value='datemodified_asc' " . ( 'datemodified_asc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_DATEMODIFIED_ASC . '</option>';
    $form .= "<option value='datemodified_desc' " . ( 'datemodified_desc' === $currSortBy ? "selected='selected'" : '' ) . '>'  . \_MB_WGARTICLE_BSORTBY_DATEMODIFIED_DESC . '</option>';
    $form .= '</select><br /><br />';

    $form .= "<br><small>*) " . \_MB_WGARTICLE_LENGTH_INFO . "</small><br><br>";

    return $form;

}
