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
    $block       = [];

    $helper        = Helper::getInstance();
    $useCategories = (bool)$helper->getConfig('use_categories');
    if (!$useCategories) {
        return $block;
    }

    $categoryHandler   = $helper->getHandler('Category');
    $permissionHandler = $helper->getHandler('Permission');
    $sysUtility        = new \Xoops\ModuleTools\Common\SysUtility();

    $typeBlock   = $options[0];
    $limit       = $options[1];
    $lengthTitle = $options[2];
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);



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
        case 'random':
            // For the block: category random
            $crCategory->setSort('RAND()');
            break;
    }

    $countView = 0;
    $categoryAll = $categoryHandler->getAll($crCategory);
    unset($crCategory);
    if (\count($categoryAll) > 0) {
        foreach (\array_keys($categoryAll) as $i) {
            if ($permissionHandler->getPermCategoryView($i)) {
                $category = $categoryAll[$i]->getValuesCategory();
                $countView++;
                $block[$i]['id']    = $category['id'];
                $block[$i]['name']  = $lengthTitle > 0 ? $sysUtility::truncateHtml($category['name'], $lengthTitle) : $category['name'];
                $block[$i]['slug']  = $category['slug'];
                if ($countView >= $limit) {
                    break;
                }
            }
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
    $helper        = Helper::getInstance();
    $useCategories = (bool)$helper->getConfig('use_categories');

    $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
    $form = "<input type='hidden' name='options[0]' value='".$options[0]."' >";
    if (!$useCategories) {
        $form .= "<div style='font-size:150%;font-weight:700' class='warning'>" . \_MB_WGARTICLE_CATEGORY_NOTUSED . "</div><br>";
    }
    $form .= \_MB_WGARTICLE_DISPLAY . ' : ';
    $form .= "<input type='text' name='options[1]' size='5' maxlength='255' value='" . $options[1] . "' >&nbsp;<br>";
    $form .= \_MB_WGARTICLE_LENGTH_TITLE . "* : <input type='text' name='options[2]' size='5' maxlength='255' value='" . $options[2] . "' ><br><br>";
    \array_shift($options);
    \array_shift($options);
    \array_shift($options);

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

    $form .= "<br><small>*) " . \_MB_WGARTICLE_LENGTH_INFO . "</small><br><br>";

    return $form;

}
