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
function b_wgarticle_category_spotlight_show($options): array
{
    $block       = [];
//    $typeBlock   = $options[0];
    $limit       = $options[1];
    $lenghtTitle   = $options[2];
    $helper      = Helper::getInstance();
    $categoryHandler = $helper->getHandler('Category');
    $crCategory = new \CriteriaCompo();
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

    if (\count($options) > 0 && (int)$options[0] > 0) {
        $crCategory->add(new \Criteria('id', '(' . \implode(',', $options) . ')', 'IN'));
        $limit = 0;
    }

    $crCategory->setSort('id');
    $crCategory->setOrder('DESC');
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
function b_wgarticle_category_spotlight_edit($options): string
{
    $helper = Helper::getInstance();
    $categoryHandler = $helper->getHandler('Category');
    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
    $form = \_MB_WGARTICLE_DISPLAY_SPOTLIGHT . ' : ';
    $form .= "<input type='hidden' name='options[0]' value='".$options[0]."' >";
    $form .= "<input type='text' name='options[1]' size='5' maxlength='255' value='" . $options[1] . "' >&nbsp;<br>";
    $form .= \_MB_WGARTICLE_TITLE_LENGTH . " : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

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
        $cat_name = \htmlspecialchars((string)$categoryAll[$i]->getVar('name'), ENT_QUOTES | ENT_HTML5);
        $form .= "<option value='" . $cat_id . "' " . (!\in_array($cat_id, $options) ? '' : "selected='selected'") . '>' . $cat_name . '</option>';
    }
    $form .= '</select>';

    return $form;

}
