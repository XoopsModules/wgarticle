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
function b_wgarticle_category_show($options): array
{
    $helper      = Helper::getInstance();
    $block       = [];
    $typeBlock   = $options[0];
    $limit       = $options[1];
    $lenghtTitle = $options[2];
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    $categoryHandler = $helper->getHandler('Category');

    $crCategory = new \CriteriaCompo();
    switch ($typeBlock) {
        case 'last':
        default:
            // For the block: category last
            $crCategory->setSort('id');
            $crCategory->setOrder('DESC');
            break;
        case 'new':
            // For the block: category new
            // New since last week: 7 * 24 * 60 * 60 = 604800
            $crCategory->add(new \Criteria('date_modified', \time() - 604800, '>='));
            $crCategory->add(new \Criteria('date_modified', \time(), '<='));
            $crCategory->setSort('date_modified');
            $crCategory->setOrder('DESC');
            break;
        case 'hits':
            // For the block: category hits
            // Table category must have cat_hits or you have to change into corresponding field name
            $crCategory->setSort('cat_hits');
            $crCategory->setOrder('DESC');
            break;
        case 'top':
            // For the block: category top
            // Table category must have cat_top or you have to change into corresponding field name
            $crCategory->setSort('cat_top');
            $crCategory->setOrder('DESC');
            break;
        case 'random':
            // For the block: category random
            $crCategory->setSort('RAND()');
            break;
    }

    $crCategory->setLimit($limit);
    $categoryAll = $categoryHandler->getAll($crCategory);
    unset($crCategory);
    if (\count($categoryAll) > 0) {
        foreach (\array_keys($categoryAll) as $i) {
            $category = $categoryAll[$i]->getValuesCategory();
            /**
             * If you want to use the parameter for limits you have to adapt the line where it should be applied
             * e.g. change
             *     $block[$i]['title'] = $categoryAll[$i]->getVar('art_title');
             * into
             *     $myTitle = $categoryAll[$i]->getVar('art_title');
             *     if ($limit > 0) {
             *         $myTitle = \substr($myTitle, 0, (int)$limit);
             *     }
             *     $block[$i]['title'] =  $myTitle;
             */
            $block[$i]['id']    = $category['id'];
            $block[$i]['name']  = $category['name'];
            $block[$i]['slug']  = $category['slug'];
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
function b_wgarticle_category_edit($options): string
{
    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
    $form = \_MB_WGARTICLE_DISPLAY . ' : ';
    $form .= "<input type='hidden' name='options[0]' value='".$options[0]."' >";
    $form .= "<input type='text' name='options[1]' size='5' maxlength='255' value='" . $options[1] . "' >&nbsp;<br>";
    $form .= \_MB_WGARTICLE_TITLE_LENGTH . " : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);


    /**
     * If you want to filter your results by e.g. a category used in yourcategory
     * then you can activate the following code, but you have to change it according your category
     */
    /*
    $helper = Helper::getInstance();
    $categoryHandler = $helper->getHandler('Category');
    $crCategory = new \CriteriaCompo();
    $crCategory->add(new \Criteria('id', 0, '!='));
    $crCategory->setSort('id');
    $crCategory->setOrder('ASC');
    $categoryAll = $categoryHandler->getAll($crCategory);
    unset($crCategory);
    $form .= \_MB_WGARTICLE_CATEGORY_TO_DISPLAY . "<br><select name='options[]' multiple='multiple' size='5'>";
    $form .= "<option value='0' " . (!\in_array(0, $options) && !\in_array('0', $options) ? '' : "selected='selected'") . '>' . \_MB_WGARTICLE_ALL_CATEGORY . '</option>';
    foreach (\array_keys($categoryAll) as $i) {
        $cat_id = $categoryAll[$i]->getVar('id');
        $form .= "<option value='" . $cat_id . "' " . (!\in_array($cat_id, $options) ? '' : "selected='selected'") . '>' . $categoryAll[$i]->getVar('name') . '</option>';
    }
    $form .= '</select>';

    */
    return $form;

}
