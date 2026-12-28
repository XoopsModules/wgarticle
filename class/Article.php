<?php

declare(strict_types=1);


namespace XoopsModules\Wgarticle;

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

use XoopsModules\Wgarticle\{
    Helper,
    Utility
};

\defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Class Object Article
 */
class Article extends \XoopsObject
{
    /**
     * @var int
     */
    public int $start = 0;

    /**
     * @var int
     */
    public int $limit = 0;

    /**
     * Constructor
     *
     */
    public function __construct()
    {
        parent::__construct();

        $this->initVar('id', \XOBJ_DTYPE_INT);
        $this->initVar('catid', \XOBJ_DTYPE_INT);
        $this->initVar('title', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('slug', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('body', \XOBJ_DTYPE_OTHER);
        $this->initVar('image', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('image_pos', \XOBJ_DTYPE_INT);
        $this->initVar('status', \XOBJ_DTYPE_INT);
        $this->initVar('weight', \XOBJ_DTYPE_INT);
        $this->initVar('date_publish_from', \XOBJ_DTYPE_INT);
        $this->initVar('date_publish_to', \XOBJ_DTYPE_INT);
        $this->initVar('date_created', \XOBJ_DTYPE_INT);
        $this->initVar('date_modified', \XOBJ_DTYPE_INT);
        $this->initVar('submitter', \XOBJ_DTYPE_INT);
    }

    /**
     * @static function getInstance
     *
     */
    public static function getInstance(): false|Article
    {
        static $instance = false;
        if (!$instance) {
            $instance = new self();
        }
        return $instance;
    }

    /**
     * The new inserted $Id
     * @return int
     */
    public function getNewInsertedIdArticle(): int
    {
        return $GLOBALS['xoopsDB']->getInsertId();
    }

    /**
     * @public function getForm
     * @return \XoopsThemeForm
     */
    public function getFormArticle(): \XoopsThemeForm
    {
        $helper = Helper::getInstance();
        $useCategories  = (bool)$helper->getConfig('use_categories');
        $artUsePublish  = (bool)$helper->getConfig('use_publish');
        $artSortDefault = (int)$helper->getConfig('article_sort');
        $useWeight      = Constants::SORT_WEIGHT_ASC === $artSortDefault || Constants::SORT_WEIGHT_DESC === $artSortDefault;

        $action = $_SERVER['REQUEST_URI'];

        //$isAdmin = \is_object($GLOBALS['xoopsUser']) && $GLOBALS['xoopsUser']->isAdmin($GLOBALS['xoopsModule']->mid());
        // Title
        $title = $this->isNew() ? \_MD_WGARTICLE_ARTICLE_ADD : \_MD_WGARTICLE_ARTICLE_EDIT;
        // Get Theme Form
        \xoops_load('XoopsFormLoader');
        $form = new \XoopsThemeForm($title, 'form', $action, 'post', true);
        $form->setExtra('enctype="multipart/form-data"');
        // Form Table category
        if ($useCategories) {
            $categoryHandler = $helper->getHandler('Category');
            $artCatidSelect = new \XoopsFormSelect(\_MD_WGARTICLE_ARTICLE_CATID, 'catid', $this->getVar('catid'));
            $artCatidSelect->addOption(0, ' ');
            $artCatidSelect->addOptionArray($categoryHandler->getList());
            $form->addElement($artCatidSelect, true);
        }
        // Form Text artTitle
        $form->addElement(new \XoopsFormText(\_MD_WGARTICLE_ARTICLE_TITLE, 'title', 50, 255, $this->getVar('title')), true);
        // Form Text artSlug
        $artSlug = new \XoopsFormText(\_MD_WGARTICLE_ARTICLE_SLUG, 'slug', 50, 255, $this->getVar('slug'));
        $artSlug->setDescription(\_MD_WGARTICLE_SLUG_DESCR);
        $form->addElement($artSlug);
        // Form Editor DhtmlTextArea artBody
        $editorConfigs = [];
        $editor = $helper->getConfig('editor');
        $editorConfigs['name'] = 'body';
        $editorConfigs['value'] = $this->getVar('body', 'e');
        $editorConfigs['rows'] = 5;
        $editorConfigs['cols'] = 40;
        $editorConfigs['width'] = '100%';
        $editorConfigs['height'] = '400px';
        $editorConfigs['editor'] = $editor;
        $form->addElement(new \XoopsFormEditor(\_MD_WGARTICLE_ARTICLE_BODY, 'body', $editorConfigs), true);
        // Form Image artImage
        // Form Image artImage: Select Uploaded Image 
        $getArtImage = $this->getVar('image');
        $artImage = $getArtImage ?: 'blank.gif';
        $imageDirectory = '/uploads/wgarticle/images/article';
        $imageTray = new \XoopsFormElementTray(\_MD_WGARTICLE_ARTICLE_IMAGE, '<br>');
        $imageSelect = new \XoopsFormSelect(\sprintf(\_MD_WGARTICLE_ARTICLE_IMAGE_UPLOADS, ".$imageDirectory/"), 'image', $artImage, 5);
        $imageArray = \XoopsLists::getImgListAsArray( \XOOPS_ROOT_PATH . $imageDirectory );
        foreach ($imageArray as $image1) {
            $imageSelect->addOption(($image1), $image1);
        }
        $imageSelect->setExtra("onchange='showImgSelected(\"imglabel_image\", \"image\", \"" . $imageDirectory . '", "", "' . \XOOPS_URL . "\")'");
        $imageTray->addElement($imageSelect);
        $imageTray->addElement(new \XoopsFormLabel('', "<br><img src='" . \XOOPS_URL . '/' . $imageDirectory . '/' . $artImage . "' id='imglabel_image' alt='' style='max-width:100px' >"));
        // Form Image artImage: Upload new image
        $maxsize = $helper->getConfig('maxsize_image');
        $imageTray->addElement(new \XoopsFormFile('<br>' . \_MD_WGARTICLE_FORM_UPLOAD_NEW, 'image', $maxsize));
        $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_SIZE, ($maxsize / 1048576) . ' '  . \_MD_WGARTICLE_FORM_UPLOAD_SIZE_MB));
        $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_IMG_WIDTH, $helper->getConfig('maxwidth_image') . ' px'));
        $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_IMG_HEIGHT, $helper->getConfig('maxheight_image') . ' px'));
        // Form Radio imagePos
        $imagePos = $this->isNew() ? Constants::IMAGE_POS_TOP : $this->getVar('image_pos');
        $imagePosSelect = new \XoopsFormRadio('<br>' . \_MD_WGARTICLE_IMAGEPOS . ': ', 'image_pos', $imagePos);
        $imagePosSelect->addOption(Constants::IMAGE_POS_TOP, \_MD_WGARTICLE_IMAGEPOS_TOP);
        $imagePosSelect->addOption(Constants::IMAGE_POS_LEFT, \_MD_WGARTICLE_IMAGEPOS_LEFT);
        $imagePosSelect->addOption(Constants::IMAGE_POS_RIGHT, \_MD_WGARTICLE_IMAGEPOS_RIGHT);
        $imagePosSelect->addOption(Constants::IMAGE_POS_BOTTOM, \_MD_WGARTICLE_IMAGEPOS_BOTTOM);
        $imageTray->addElement($imagePosSelect);
        $form->addElement($imageTray);
        // Form Select Status artStatus
        $artStatusSelect = new \XoopsFormSelect(\_MD_WGARTICLE_ARTICLE_STATUS, 'status', $this->getVar('status'));
        $artStatusSelect->addOption(Constants::STATUS_NONE, \_MD_WGARTICLE_STATUS_NONE);
        $artStatusSelect->addOption(Constants::STATUS_OFFLINE, \_MD_WGARTICLE_STATUS_OFFLINE);
        $artStatusSelect->addOption(Constants::STATUS_SUBMITTED, \_MD_WGARTICLE_STATUS_SUBMITTED);
        //$artStatusSelect->addOption(Constants::STATUS_APPROVED, \_MD_WGARTICLE_STATUS_APPROVED);
        $artStatusSelect->addOption(Constants::STATUS_ONLINE, \_MD_WGARTICLE_STATUS_ONLINE);
        $form->addElement($artStatusSelect, true);
        // Form art_publish...
        $artDatePublishFrom = $this->isNew() ? \time() : $this->getVar('date_publish_from');
        //Unix-Timestamp for 2099-12-31 00:00:00 UTC = 4102358400
        $artDatePublishTo = $this->isNew() ? 4102358400 : $this->getVar('date_publish_to');
        if ($artUsePublish) {
            $datePublishTray = new \XoopsFormElementTray(\_MD_WGARTICLE_ARTICLE_DATE_PUBLISH, '<br>');
            // Form Text Date Select artDate_publish_from
            $datePublishTray->addElement(new \XoopsFormDateTime(\_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_FROM, 'date_publish_from', '', $artDatePublishFrom));
            // Form Text Date Select artDate_publish_to
            $datePublishTray->addElement(new \XoopsFormDateTime(\_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_TO, 'date_publish_to', '', $artDatePublishTo));
            $form->addElement($datePublishTray);
        } else {
            $form->addElement(new \XoopsFormHidden('date_publish_from', $artDatePublishFrom));
            $form->addElement(new \XoopsFormHidden('date_publish_to', $artDatePublishTo));
        }
        // Form Text artWeight
        $artWeight = $this->isNew() ? '0' : $this->getVar('weight');
        if ($useWeight) {
            $form->addElement(new \XoopsFormText(\_MD_WGARTICLE_ARTICLE_WEIGHT, 'weight', 20, 150, $artWeight));
        } else {
            $form->addElement(new \XoopsFormHidden('weight', $artWeight));
        }
        // Form Text Date date_created
        $artDateCreated = $this->isNew() ? \time() : $this->getVar('date_created');
        $artDateCreatedFormatted = '';
        if (!$this->isNew()) {
            $artDateCreatedFormatted = \formatTimestamp($artDateCreated, 'm');
        }
        $form->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_ARTICLE_DATE_CREATED, $artDateCreatedFormatted));
        $form->addElement(new \XoopsFormHidden('date_created', $artDateCreated));

        // Form Text Date artDate_modified
        $artDateModified = $this->isNew() ? \time() : $this->getVar('date_modified');
        $artDateModifiedFormatted = '';
        if (!$this->isNew()) {
            $artDateModifiedFormatted = \formatTimestamp($artDateModified, 'm');
        }
        $form->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_ARTICLE_DATE_MODIFIED, $artDateModifiedFormatted));
        $form->addElement(new \XoopsFormHidden('date_modified', $artDateModified));
        // Form Select User artSubmitter
        $uidCurrent = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->uid() : 0;
        $artSubmitter = $this->isNew() ? $uidCurrent : $this->getVar('submitter');
        $form->addElement(new \XoopsFormSelectUser(\_MD_WGARTICLE_ARTICLE_SUBMITTER, 'submitter', false, $artSubmitter));
        // To Save
        $form->addElement(new \XoopsFormHidden('op', 'save'));
        $form->addElement(new \XoopsFormHidden('start', $this->start));
        $form->addElement(new \XoopsFormHidden('limit', $this->limit));
        $form->addElement(new \XoopsFormButtonTray('', \_SUBMIT, 'submit', '', false));
        return $form;
    }

    /**
     * Get Values
     *
     * @param array $categoryList
     * @return array
     */
    public function getValuesArticle(array $categoryList): array
    {
        $helper  = Helper::getInstance();
        $utility = new Utility();
        $sysUtility = new \Xoops\ModuleTools\Common\SysUtility();
        $ret = $this->getValues(null, null, null);
        $editorMaxchar = (int)$helper->getConfig('truncate_maxchar');
        if (count($categoryList) > 0) {
            $catId   = $ret['catid'];
            if (isset($categoryList[$catId])) {
                $catName = $categoryList[$catId]->getVar('name') ?? '';
            } else {
                $catName = \_MD_WGARTICLE_INVALID_CATID;
            }

            $ret['catname'] = $catName;
        }
        $ret['body_text']      = $this->getVar('body', 'e');
        $ret['body_short']     = $sysUtility::truncateHtml($ret['body_text'], $editorMaxchar);
        if('blank.gif' === $ret['image']) {
            $ret['image'] = '';
        }
        $ret['image_pos_text'] = $utility::getImagePosText((int)$ret['image_pos']);
        $status                = $ret['status'];
        switch ($status) {
            case Constants::STATUS_NONE:
            default:
                $status_text = \_MD_WGARTICLE_STATUS_NONE;
                break;
            case Constants::STATUS_OFFLINE:
                $status_text = \_MD_WGARTICLE_STATUS_OFFLINE;
                break;
            case Constants::STATUS_SUBMITTED:
                $status_text = \_MD_WGARTICLE_STATUS_SUBMITTED;
                break;
            case Constants::STATUS_APPROVED:
                $status_text = \_MD_WGARTICLE_STATUS_APPROVED;
                break;
            case Constants::STATUS_ONLINE:
                $status_text = \_MD_WGARTICLE_STATUS_ONLINE;
                break;
        }
        $ret['status_text']            = $status_text;
        $ret['date_publish_from_text'] = \formatTimestamp($ret['date_publish_from'], 'm');
        $ret['date_publish_to_text']   = \formatTimestamp($ret['date_publish_to'], 'm');
        $ret['date_created_text']      = \formatTimestamp($ret['date_created'], 'm');
        $ret['date_modified_text']     = \formatTimestamp($ret['date_modified'], 'm');
        $ret['submitter_text']         = \XoopsUser::getUnameFromId($ret['submitter']);
        return $ret;
    }
}
