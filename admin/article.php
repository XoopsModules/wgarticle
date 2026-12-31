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
use XoopsModules\Wgarticle\{
    Constants,
    SeoHelper
};
use Xoops\ModuleTools\Common;

require_once __DIR__ . '/header.php';
// Get all request values
$op    = Request::getCmd('op', 'list');
$artId = $articleHandler->getArticleId(Request::getInt('id'), Request::getString('article'));
$catId = $categoryHandler->getCategoryId(Request::getInt('catid'), Request::getString('category'));
$start = Request::getInt('start');
$limit = Request::getInt('limit', $helper->getConfig('adminpager'));
$GLOBALS['xoopsTpl']->assign('start', $start);
$GLOBALS['xoopsTpl']->assign('limit', $limit);

$artUsePublish  = (bool)$helper->getConfig('use_publish');

switch ($op) {
    case 'list':
    default:
        $GLOBALS['xoopsTpl']->assign('wgarticle_form_token', $GLOBALS['xoopsSecurity']->getTokenHTML());
        $GLOBALS['xoopsTpl']->assign('wgarticle_btn_token', $GLOBALS['xoopsSecurity']->createToken());

        // Define Stylesheet
        $GLOBALS['xoTheme']->addStylesheet($style, null);
        $templateMain = 'wgarticle_admin_article.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('article.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_ADD, 'article.php?op=new');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));

        $artSortDefault = (int)$helper->getConfig('article_sort');
        $useCategories  = (bool)$helper->getConfig('use_categories');
        $GLOBALS['xoopsTpl']->assign('use_categories', $useCategories);

        $crCategory = new \CriteriaCompo();
        if ($useCategories) {
            $formSelect = $categoryHandler->getFormCategoryList($catId);
            $GLOBALS['xoopsTpl']->assign('form_select', $formSelect->render());
            if ($catId > 0) {
                $crCategory->add(new \Criteria('id', $catId));
            }
        }
        $articleCount = $articleHandler->getCount($crCategory);
        $GLOBALS['xoopsTpl']->assign('wgarticle_url', \WGARTICLE_URL);
        $GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
        // Table view article
        if ($articleCount > 0) {
            $categoryList  = [];
            $permArtView   = $permissionHandler->getPermArticleView($catId);
            $permArtSubmit = $permissionHandler->getPermArticleSubmit($catId);
            $catSortBy     = 'id';
            $catOrderBy    = 'asc';
            $useWeight     = Constants::SORT_WEIGHT_ASC === $artSortDefault || Constants::SORT_WEIGHT_DESC === $artSortDefault;
            $crArticle     = new \CriteriaCompo();
            if ($useCategories) {
                $categoryList = $categoryHandler->getCategoryList();
                if ($catId > 0) {
                    $crArticle->add(new \Criteria('catid', $catId));
                }
            }

            $crArticle->setStart($start);
            $crArticle->setLimit($limit);
            $artSort = $articleHandler->getArticleSortByValue($artSortDefault);
            $crArticle->setSort($artSort['sort']);
            $crArticle->setOrder($artSort['order']);
            $articleAll = $articleHandler->getAll($crArticle);

            $GLOBALS['xoopsTpl']->assign('use_publish', $artUsePublish);
            $GLOBALS['xoopsTpl']->assign('use_weight', $useWeight);
            // read data all articles
            $articles = [];
            foreach (\array_keys($articleAll) as $i) {
                if ($permArtView) {
                    $articles[$i] = $articleAll[$i]->getValuesArticle($categoryList);
                    if ($useCategories && '' === $articles[$i]['catname']) {
                        $articles[$i]['catname'] = _MD_WGARTICLE_INVALID_CATID;
                        $articles[$i]['invalidcat'] = true;
                    }
                    $articles[$i]['perm_artsubmit'] = $permArtSubmit;
                    $articles[$i]['perm_artview']   = $permArtView;
                }
            }

            $GLOBALS['xoopsTpl']->assign('article_count', count($articles));
            $GLOBALS['xoopsTpl']->assign('article_list', $articles);
            // Display Navigation
            if ($articleCount > $limit) {
                require_once \XOOPS_ROOT_PATH . '/class/pagenav.php';
                $pagenav = new \XoopsPageNav($articleCount, $limit, $start, 'start', 'op=list&limit=' . $limit);
                $GLOBALS['xoopsTpl']->assign('pagenav', $pagenav->renderNav());
            }
        } else {
            $GLOBALS['xoopsTpl']->assign('error', \_AM_WGARTICLE_THEREARENO_ARTICLE);
        }
        break;
    case 'new':
        $templateMain = 'wgarticle_admin_article.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('article.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_LIST, 'article.php', 'list');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Form Create
        $articleObj = $articleHandler->create();
        $form = $articleObj->getFormArticle();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'clone':
        $templateMain = 'wgarticle_admin_article.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('article.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_LIST, 'article.php', 'list');
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_ADD, 'article.php?op=new');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Request source
        $artIdSource = Request::getInt('id_source');
        // Check params
        if (0 === $artIdSource) {
            \redirect_header('article.php?op=list', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        // Get Form
        $articleObjSource = $articleHandler->get($artIdSource);
        if (!\is_object($articleObjSource)) {
            \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $articleObj = $articleObjSource->xoopsClone();
        $articleObj->setNew();
        $articleObj->setVar('id', 0);
        $form = $articleObj->getFormArticle();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'save':
        $templateMain = 'wgarticle_admin_article.tpl';
        // Security Check
        if (!$GLOBALS['xoopsSecurity']->check()) {
            \redirect_header('article.php', 3, \implode(',', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        if ($artId > 0) {
            $articleObj = $articleHandler->get($artId);
        } else {
            $articleObj = $articleHandler->create();
        }
        if (!\is_object($articleObj)) {
            \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        // Set Vars
        $uploaderErrors = '';
        $artTitle =  Request::getString('title');
        $articleObj->setVar('title', $artTitle);
        $articleObj->setVar('catid', Request::getInt('catid'));
        // Set Var slug
        $artSlug = preg_replace('/[^a-z0-9]+/', '-', mb_strtolower(Request::getString('slug')));
        if ('' === $artSlug) {
            $artSlug = SeoHelper::createUniqueSlug(Constants::TABLE_ARTICLE, mb_strtolower($artTitle), $artId);
        } else {
            if (!SeoHelper::checkSlugUnique(Constants::TABLE_ARTICLE, $artSlug, $artId)) {
                $artSlug = SeoHelper::createUniqueSlug(Constants::TABLE_ARTICLE, $artSlug, $artId);
            }
        }
        $articleObj->setVar('slug', $artSlug);
        $articleObj->setVar('body', Request::getText('body'));
        // Set Var art_image
        $artImage = Request::getArray('image', [], 'FILES');
        $filename = $artImage['name'];
        if ('' !== (string)$filename) {
            require_once \XOOPS_ROOT_PATH . '/class/uploader.php';
            $uploadFile0 = Request::getArray('xoops_upload_file')[0];
            $imgNameDef = trim(preg_replace('/[^a-z0-9]+/', '-', mb_strtolower(Request::getString('title'))));
            if ('' === $imgNameDef) {
                $imgNameDef = 'image';
            }
            $uploader = new \XoopsMediaUploader(\WGARTICLE_UPLOAD_IMAGE_PATH . '/article/', 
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
                        $imgPath = \WGARTICLE_UPLOAD_IMAGE_PATH . '/article/' . $savedFilename;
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
                    $articleObj->setVar('image', $savedFilename);
                } else {
                    $uploaderErrors .= '<br>' . $uploader->getErrors();
                }
            } else {
                if ($filename > '') {
                    $uploaderErrors .= '<br>' . $uploader->getErrors();
                }
                $articleObj->setVar('image', Request::getString('image'));
            }
        } else {
            $articleObj->setVar('image', Request::getString('image'));
        }
        $articleObj->setVar('image_pos', Request::getInt('image_pos'));
        $articleObj->setVar('status', Request::getInt('status'));
        $artWeight = Request::getInt('weight');
        if (0 === $artWeight) {
            $artWeight = $articleHandler->getMaxArticleWeight() + 1;
        }
        $articleObj->setVar('weight', $artWeight);

        if ($artUsePublish) {
            // get date_publish_from
            $artDatePublishFromArr = Request::getArray('date_publish_from');
            if (!isset($artDatePublishFromArr['date']) || !isset($artDatePublishFromArr['time'])) {
                // Get Form
                $GLOBALS['xoopsTpl']->assign('error', \_MD_WGARTICLE_INVALID_DATE);
                $form = $articleObj->getFormArticle();
                $GLOBALS['xoopsTpl']->assign('form', $form->render());
                break;
            }
            $artDatePublishFromObj = \DateTime::createFromFormat(\_SHORTDATESTRING, $artDatePublishFromArr['date']);
            if (false === $artDatePublishFromObj) {
                // Get Form
                $GLOBALS['xoopsTpl']->assign('error', \_MD_WGARTICLE_INVALID_DATE);
                $form = $articleObj->getFormArticle();
                $GLOBALS['xoopsTpl']->assign('form', $form->render());
                break;
            }
            $artDatePublishFromObj->setTime(0, 0);
            $articleDatePublishFrom = $artDatePublishFromObj->getTimestamp() + (int)$artDatePublishFromArr['time'];
            $articleObj->setVar('date_publish_from', $articleDatePublishFrom);
            // get date_publish_to
            $artDatePublishToArr = Request::getArray('date_publish_to');
            if (!isset($artDatePublishToArr['date']) || !isset($artDatePublishToArr['time'])) {
                // Get Form
                $GLOBALS['xoopsTpl']->assign('error', \_MD_WGARTICLE_INVALID_DATE);
                $form = $articleObj->getFormArticle();
                $GLOBALS['xoopsTpl']->assign('form', $form->render());
                break;
            }
            $artDatePublishToObj = \DateTime::createFromFormat(\_SHORTDATESTRING, $artDatePublishToArr['date']);
            if (false === $artDatePublishToObj) {
                // Get Form
                $GLOBALS['xoopsTpl']->assign('error', \_MD_WGARTICLE_INVALID_DATE);
                $form = $articleObj->getFormArticle();
                $GLOBALS['xoopsTpl']->assign('form', $form->render());
                break;
            }
            $artDatePublishToObj->setTime(0, 0);
            $articleDatePublishTo = $artDatePublishToObj->getTimestamp() + (int)$artDatePublishToArr['time'];
            $articleObj->setVar('date_publish_to', $articleDatePublishTo);
        } else {
            $articleObj->setVar('date_publish_from', Request::getInt('date_publish_from'));
            $articleObj->setVar('date_publish_to', Request::getInt('date_publish_to'));
        }
        $articleObj->setVar('date_created', Request::getInt('date_created'));
        $articleObj->setVar('date_modified', Request::getInt('date_modified'));
        $articleObj->setVar('submitter', Request::getInt('submitter'));
        // Insert Data
        if ($articleHandler->insert($articleObj)) {
            $savedArtId = $artId > 0 ? $artId : $articleObj->getNewInsertedIdArticle();
            if ('' !== $uploaderErrors) {
                \redirect_header('article.php?op=edit&id=' . $savedArtId . '&catid=' . $catId, 5, $uploaderErrors);
            } else {
                \redirect_header('article.php?op=list&catid=' . $catId . '&start=' . $start . '&limit=' . $limit, 2, \_MD_WGARTICLE_FORM_OK);
            }
        }
        // Get Form
        $GLOBALS['xoopsTpl']->assign('error', $articleObj->getHtmlErrors());
        $form = $articleObj->getFormArticle();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'edit':
        $templateMain = 'wgarticle_admin_article.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('article.php'));
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_ADD, 'article.php?op=new');
        $adminObject->addItemButton(\_MD_WGARTICLE_ARTICLE_LIST, 'article.php', 'list');
        $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
        // Get Form
        $articleObj = $articleHandler->get($artId);
        if (!\is_object($articleObj)) {
            \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $articleObj->start = $start;
        $articleObj->limit = $limit;
        $form = $articleObj->getFormArticle();
        $GLOBALS['xoopsTpl']->assign('form', $form->render());
        break;
    case 'delete':
        $templateMain = 'wgarticle_admin_article.tpl';
        $GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('article.php'));
        $articleObj = $articleHandler->get($artId);
        if (!\is_object($articleObj)) {
            \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
        }
        $artTitle = $articleObj->getVar('title');
        if (1 === Request::getInt('ok')) {
            if (!$GLOBALS['xoopsSecurity']->check()) {
                \redirect_header('article.php', 3, \implode(', ', $GLOBALS['xoopsSecurity']->getErrors()));
            }
            if ($articleHandler->delete($articleObj)) {
                \redirect_header('article.php', 3, \_MD_WGARTICLE_FORM_DELETE_OK);
            } else {
                $GLOBALS['xoopsTpl']->assign('error', $articleObj->getHtmlErrors());
            }
        } else {
            $customConfirm = new Common\Confirm(
                ['ok' => 1, 'id' => $artId, 'start' => $start, 'limit' => $limit, 'op' => 'delete'],
                $_SERVER['REQUEST_URI'],
                \sprintf(\_MD_WGARTICLE_FORM_SURE_DELETE, $artTitle));
            $form = $customConfirm->getFormConfirm();
            $GLOBALS['xoopsTpl']->assign('form', $form->render());
        }
        break;
    case 'order':
        if (!$GLOBALS['xoopsSecurity']->check()) {
            \redirect_header('article.php', 3, \implode(', ', $GLOBALS['xoopsSecurity']->getErrors()));
        }
        $order = Request::getArray('order');
        for ($i = 0, $iMax = \count($order); $i < $iMax; $i++) {
            $articleObj = $articleHandler->get($order[$i]);
            if (!\is_object($articleObj)) {
                \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
            }
            $articleObj->setVar('weight', $start + $i + 1);
            $articleHandler->insert($articleObj);
        }
        $GLOBALS['xoopsTpl']->assign('wgarticle_form_token', $GLOBALS['xoopsSecurity']->getTokenHTML());
        $GLOBALS['xoopsTpl']->assign('wgarticle_btn_token', $GLOBALS['xoopsSecurity']->createToken());
        break;
}
require_once __DIR__ . '/footer.php';
