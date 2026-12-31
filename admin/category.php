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
use XoopsModules\Wgarticle\ {
    Constants,
    SeoHelper
};
use Xoops\ModuleTools\Common;

require_once __DIR__ . '/header.php';
// Get all request values
$op    = Request::getCmd('op', 'list');
$catId = $categoryHandler->getCategoryId(Request::getInt('id'), Request::getString('category'));
$start = Request::getInt('start');
$limit = Request::getInt('limit', $helper->getConfig('adminpager'));
$GLOBALS['xoopsTpl']->assign('start', $start);
$GLOBALS['xoopsTpl']->assign('limit', $limit);

switch ($op) {
    case 'list':
    default:
        // Define Stylesheet
        $GLOBALS['xoTheme']->addStylesheet($style, null);
        $templateMain = 'wgarticle_admin_category.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('category.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_ADD, 'category.php?op=new');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        $categoryCount = $categoryHandler->getCountCategory();
        $categoryAll = $categoryHandler->getAllCategory($start, $limit);
        $GLOBALS['xoopsTpl']->assign('category_count', $categoryCount);
        $GLOBALS['xoopsTpl']->assign('wgarticle_url', \WGARTICLE_URL);
        $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
        // Table view category
        if ($categoryCount > 0) {
            foreach (\array_keys($categoryAll) as $i) {
                $category = $categoryAll[$i]->getValuesCategory();
                $GLOBALS['xoopsTpl']->append('category_list', $category);
                unset($category);
            }
            // Display Navigation
            if ($categoryCount > $limit) {
                require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
                $pagenav = new \XoopsPageNav($categoryCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
                $GLOBALS['xoopsTpl']->assign('pagenav', $pagenav->renderNav());
            }
        } else {
            $GLOBALS['xoopsTpl']->assign('error', \_AM_WGARTICLE_THEREARENO_CATEGORY);
        }
        break;
    case 'new':
        $templateMain = 'wgarticle_admin_category.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('category.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_LIST, 'category.php', 'list');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Form Create
        $categoryObj = $categoryHandler->create();
        $form = $categoryObj->getFormCategory();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'clone':
        $templateMain = 'wgarticle_admin_category.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('category.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_LIST, 'category.php', 'list');
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_ADD, 'category.php?op=new');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Request source
        $catIdSource = Request::getInt('id_source');
        // Check params
        if (0 === $catIdSource) {
            \redirect_header('category.php?op=list', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        // Get Form
        $categoryObjSource = $categoryHandler->get($catIdSource);
        if (!\is_object($categoryObjSource)) {
            \redirect_header('category.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $categoryObj = $categoryObjSource->xoopsClone();
        $categoryObj->setNew();
        $categoryObj->setVar('id', 0);
        $form = $categoryObj->getFormCategory();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'save':
        $templateMain = 'wgarticle_admin_category.tpl';
        // Security Check
        if (!$GLOBALS['xoopsSecurity']->check()) {
            \redirect_header('category.php', 3, \implode(',', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        if ($catId > 0) {
            $categoryObj = $categoryHandler->get($catId);
        } else {
            $categoryObj = $categoryHandler->create();
        }
        if (!\is_object($categoryObj)) {
            \redirect_header('category.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        // Set Vars
        $uploaderErrors = '';
        $catName =  Request::getString('name');
        $categoryObj->setVar('name', $catName);
        // Set Var slug
        $catSlug = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower(Request::getString('slug')));
        if ('' === $catSlug) {
            $catSlug = SeoHelper::createUniqueSlug(Constants::TABLE_CATEGORY, mb_strtolower($catName), $catId);
        } else {
            if (!SeoHelper::checkSlugUnique(Constants::TABLE_CATEGORY, $catSlug, $catId)) {
                $catSlug = SeoHelper::createUniqueSlug(Constants::TABLE_CATEGORY, $catSlug, $catId);
            }
        }
        $categoryObj->setVar('slug', $catSlug);
        $categoryObj->setVar('descr', Request::getText('descr'));
        // Set Var cat_image
        $catImage = Request::getArray('image', [], 'FILES');
        $filename = $catImage['name'];
        if ('' !== (string)$filename) {
            require_once \XOOPS_ROOT_PATH . '/class/uploader.php';
            $uploadFile0 = Request::getArray('xoops_upload_file')[0];
            $imgNameDef = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower(Request::getString('name')));
            if ('' === $imgNameDef) {
                $imgNameDef = 'image';
            }
            $uploader = new \XoopsMediaUploader(\WGARTICLE_UPLOAD_IMAGE_PATH . '/category/', 
                                                    $helper->getConfig('mimetypes_image'), 
                                                    $helper->getConfig('maxsize_image'), null, null);
            if (!empty($uploadFile0) && $uploader->fetchMedia($uploadFile0)) {
                $uploader->setPrefix($imgNameDef);
                if ($uploader->upload()) {
                    $savedFilename = $uploader->getSavedFileName();
                    $maxwidth  = (int)$helper->getConfig('maxwidth_image');
                    $maxheight = (int)$helper->getConfig('maxheight_image');
                    if ($maxwidth > 0 && $maxheight > 0) {
                    // Resize image
                        $imgPath = \WGARTICLE_UPLOAD_IMAGE_PATH . '/category/' . $savedFilename;
                        // write a new file first, so that a problem cannot damage the uploaded image
                        $resized = (new Common\Resizer())->resize(new Common\ResizeRequest($imgPath, $imgPath . '.new', $maxwidth, $maxheight));
                        if ($resized->ok) {
                            \rename($imgPath . '.new', $imgPath);
                        } else {
                            if (\is_file($imgPath . '.new')) {
                                \unlink($imgPath . '.new');
                            }
                            $uploaderErrors .= '<br>' . \htmlspecialchars((string)$resized->error, \ENT_QUOTES | \ENT_HTML5);
                        }
                    }
                    $categoryObj->setVar('image', $savedFilename);
                } else {
                    $uploaderErrors .= '<br>' . $uploader->getErrors();
                }
            } else {
                if ($filename > '') {
                    $uploaderErrors .= '<br>' . $uploader->getErrors();
                }
                $categoryObj->setVar('image', Request::getString('image'));
            }
        } else {
            $categoryObj->setVar('image', Request::getString('image'));
        }
        $categoryObj->setVar('image_pos', Request::getInt('image_pos'));
        $categoryObj->setVar('sort', Request::getInt('sort'));
        $catWeight = Request::getInt('weight');
        if (0 === $catWeight) {
            $catWeight = $categoryHandler->getMaxCategoryWeight() + 1;
        }
        $categoryObj->setVar('weight', $catWeight);
        $categoryDate_modifiedObj = \DateTime::createFromFormat(\_SHORTDATESTRING, Request::getString('date_modified'));
        if (false === $categoryDate_modifiedObj) {
            // Get Form
            $GLOBALS['xoopsTpl']->assign('error', \_MD_WGARTICLE_INVALID_DATE);
            $form = $categoryObj->getFormCategory();
            $GLOBALS['xoopsTpl']->assign('form', $form->render());
            break;
        }
        $categoryObj->setVar('date_modified', $categoryDate_modifiedObj->getTimestamp());
        $categoryObj->setVar('submitter', Request::getInt('submitter'));
        // Insert Data
        if ($categoryHandler->insert($categoryObj)) {
            // reset category list
            $categoryHandler->resetCategoryListCache();
            // set permissions
            $savedCatId = $catId > 0 ? $catId : $categoryObj->getNewInsertedIdCategory();
            $permId = $savedCatId;
            $grouppermHandler = \xoops_getHandler('groupperm');
            $mid = $GLOBALS['xoopsModule']->getVar('mid');
            $permMap = [
                'groups_approve_catarticle' => 'wgarticle_approve_catarticle',
                'groups_submit_catarticle'  => 'wgarticle_submit_catarticle',
                'groups_view_catarticle'    => 'wgarticle_view_catarticle',
            ];

            foreach ($permMap as $fieldName => $permName) {
                $groups = \Xmf\Request::getArray($fieldName, [], 'POST');
                $groups = \array_map('intval', $groups);

                // activate group 1 always, even if not selected
                if (!\in_array(1, $groups, true)) {
                    $groups[] = 1;
                }

                // delete old perms
                $grouppermHandler->deleteByModule($mid, $permName, $permId);

                // save perms new
                foreach (\array_unique($groups) as $groupId) {
                    $grouppermHandler->addRight($permName, $permId, $groupId, $mid);
                }
            }
            // final redirect
            if ('' !== $uploaderErrors) {
                \redirect_header('category.php?op=edit&id=' . $savedCatId, 5, $uploaderErrors);
            } else {
                \redirect_header('category.php?op=list&start=' . $start . '&limit=' . $limit, 2, \_MD_WGARTICLE_FORM_OK);
            }
        }
        // Get Form in case of error during save
        $GLOBALS['xoopsTpl']->assign('error', $categoryObj->getHtmlErrors());
        $form = $categoryObj->getFormCategory();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'edit':
        $templateMain = 'wgarticle_admin_category.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('category.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_ADD, 'category.php?op=new');
        $adminObject->addItemButton(\_MD_WGARTICLE_CATEGORY_LIST, 'category.php', 'list');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Get Form
        $categoryObj = $categoryHandler->get($catId);
        if (!\is_object($categoryObj)) {
            \redirect_header('category.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $categoryObj->start = $start;
        $categoryObj->limit = $limit;
        $form = $categoryObj->getFormCategory();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'delete':
        $templateMain = 'wgarticle_admin_category.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('category.php'));
        $categoryObj = $categoryHandler->get($catId);
        if (!\is_object($categoryObj)) {
            \redirect_header('category.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $catName = $categoryObj->getVar('name');
        if (1 === Request::getInt('ok')) {
            if (!$GLOBALS['xoopsSecurity']->check()) {
                \redirect_header('category.php', 3, \implode(', ', $GLOBALS['xoopsSecurity']->getErrors()));
            }
            if ($categoryHandler->delete($categoryObj)) {
                // reset category list
                $categoryHandler->resetCategoryListCache();
                \redirect_header('category.php', 3, \_MD_WGARTICLE_FORM_DELETE_OK);
            } else {
                $GLOBALS['xoopsTpl']->assign('error', $categoryObj->getHtmlErrors());
            }
        } else {
            xoops_confirm(['ok' => 1, 'id' => $catId, 'start' => $start, 'limit' => $limit, 'op' => 'delete'], 'category.php', \sprintf(\_MD_WGARTICLE_FORM_SURE_DELETE, $catName), \constant('_CO_WGARTICLE_CONFIRM'));
        }
        break;
}
require_once __DIR__ . '/footer.php';
