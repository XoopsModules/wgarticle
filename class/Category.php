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
    Utility,
    Common\SysUtility
};


\defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Class Object Category
 */
class Category extends \XoopsObject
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
        $this->initVar('name', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('slug', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('descr', \XOBJ_DTYPE_OTHER);
        $this->initVar('image', \XOBJ_DTYPE_TXTBOX);
        $this->initVar('image_pos', \XOBJ_DTYPE_INT);
        $this->initVar('weight', \XOBJ_DTYPE_INT);
        $this->initVar('date_modified', \XOBJ_DTYPE_INT);
        $this->initVar('submitter', \XOBJ_DTYPE_INT);
    }

    /**
     * @static function getInstance
     *
     */
    public static function getInstance(): Category|false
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
    public function getNewInsertedIdCategory(): int
    {
        return $GLOBALS['xoopsDB']->getInsertId();
    }

    /**
     * @public function getForm
     *
     * @return \XoopsThemeForm
     */
    public function getFormCategory(): \XoopsThemeForm
    {
        $helper = Helper::getInstance();
        $action = $_SERVER['REQUEST_URI'];

        //$isAdmin = \is_object($GLOBALS['xoopsUser']) && $GLOBALS['xoopsUser']->isAdmin($GLOBALS['xoopsModule']->mid());
        // Permissions for uploader
        $grouppermHandler = \xoops_getHandler('groupperm');
        $groups = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->getGroups() : [\XOOPS_GROUP_ANONYMOUS];
        $permissionUpload = $grouppermHandler->checkRight('upload_groups', 32, $groups, $GLOBALS['xoopsModule']->getVar('mid'));
        // Title
        $title = $this->isNew() ? \_MD_WGARTICLE_CATEGORY_ADD : \_MD_WGARTICLE_CATEGORY_EDIT;
        // Get Theme Form
        \xoops_load('XoopsFormLoader');
        $form = new \XoopsThemeForm($title, 'form', $action, 'post', true);
        $form->setExtra('enctype="multipart/form-data"');
        // Form Text catName
        $form->addElement(new \XoopsFormText(\_MD_WGARTICLE_CATEGORY_NAME, 'name', 50, 255, $this->getVar('name')), true);
        // Form Text catSlug
        $catSlug = new \XoopsFormText(\_MD_WGARTICLE_CATEGORY_SLUG, 'slug', 50, 255, $this->getVar('slug'));
        $catSlug-> setDescription(\_MD_WGARTICLE_SLUG_DESCR);
        $form->addElement($catSlug);
        // Form Editor DhtmlTextArea catDescr
        $editorConfigs = [];
        $editor = $helper->getConfig('editor');
        $editorConfigs['name'] = 'descr';
        $editorConfigs['value'] = $this->getVar('descr', 'e');
        $editorConfigs['rows'] = 5;
        $editorConfigs['cols'] = 40;
        $editorConfigs['width'] = '100%';
        $editorConfigs['height'] = '400px';
        $editorConfigs['editor'] = $editor;
        $form->addElement(new \XoopsFormEditor(\_MD_WGARTICLE_CATEGORY_DESCR, 'descr', $editorConfigs));
        // Form Image catImage
        // Form Image catImage: Select Uploaded Image 
        $getCatImage = $this->getVar('image');
        $catImage = $getCatImage ?: 'blank.gif';
        $imageDirectory = '/uploads/wgarticle/images/category';
        $imageTray = new \XoopsFormElementTray(\_MD_WGARTICLE_CATEGORY_IMAGE, '<br>');
        $imageSelect = new \XoopsFormSelect(\sprintf(\_MD_WGARTICLE_CATEGORY_IMAGE_UPLOADS, ".$imageDirectory/"), 'image', $catImage, 5);
        $imageArray = \XoopsLists::getImgListAsArray( \XOOPS_ROOT_PATH . $imageDirectory );
        foreach ($imageArray as $image1) {
            $imageSelect->addOption(($image1), $image1);
        }
        $imageSelect->setExtra("onchange='showImgSelected(\"imglabel_image\", \"image\", \"" . $imageDirectory . '", "", "' . \XOOPS_URL . "\")'");
        $imageTray->addElement($imageSelect);
        $imageTray->addElement(new \XoopsFormLabel('', "<br><img src='" . \XOOPS_URL . '/' . $imageDirectory . '/' . $catImage . "' id='imglabel_image' alt='' style='max-width:100px' >"));
        // Form Image catImage: Upload new image
        if ($permissionUpload) {
            $maxsize = $helper->getConfig('maxsize_image');
            $imageTray->addElement(new \XoopsFormFile('<br>' . \_MD_WGARTICLE_FORM_UPLOAD_NEW, 'image', $maxsize));
            $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_SIZE, ($maxsize / 1048576) . ' '  . \_MD_WGARTICLE_FORM_UPLOAD_SIZE_MB));
            $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_IMG_WIDTH, $helper->getConfig('maxwidth_image') . ' px'));
            $imageTray->addElement(new \XoopsFormLabel(\_MD_WGARTICLE_FORM_UPLOAD_IMG_HEIGHT, $helper->getConfig('maxheight_image') . ' px'));
        }
        $imagePos = $this->isNew() ? Constants::IMAGE_POS_TOP : $this->getVar('image_pos');
        $imagePosSelect = new \XoopsFormRadio('<br>' . \_MD_WGARTICLE_IMAGEPOS . ': ', 'image_pos', $imagePos);
        $imagePosSelect->addOption(Constants::IMAGE_POS_TOP, \_MD_WGARTICLE_IMAGEPOS_TOP);
        $imagePosSelect->addOption(Constants::IMAGE_POS_LEFT, \_MD_WGARTICLE_IMAGEPOS_LEFT);
        $imagePosSelect->addOption(Constants::IMAGE_POS_RIGHT, \_MD_WGARTICLE_IMAGEPOS_RIGHT);
        $imagePosSelect->addOption(Constants::IMAGE_POS_BOTTOM, \_MD_WGARTICLE_IMAGEPOS_BOTTOM);
        $imageTray->addElement($imagePosSelect);
        $form->addElement($imageTray);

        // Form Text catWeight
        $catWeight = $this->isNew() ? '0' : $this->getVar('weight');
        $form->addElement(new \XoopsFormText(\_MD_WGARTICLE_CATEGORY_WEIGHT, 'weight', 20, 150, $catWeight), true);
        // Form Text Date Select catDate_modified
        $catDate_modified = $this->isNew() ? \time() : $this->getVar('date_modified');
        $form->addElement(new \XoopsFormTextDateSelect(\_MD_WGARTICLE_CATEGORY_DATE_MODIFIED, 'date_modified', '', $catDate_modified), true);
        // Form Select User catSubmitter
        $uidCurrent = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->uid() : 0;
        $catSubmitter = $this->isNew() ? $uidCurrent : $this->getVar('submitter');
        $form->addElement(new \XoopsFormSelectUser(\_MD_WGARTICLE_CATEGORY_SUBMITTER, 'submitter', false, $catSubmitter), true);
        // Permissions
        $memberHandler = \xoops_getHandler('member');
        $groupList = $memberHandler->getGroupList();
        $grouppermHandler = \xoops_getHandler('groupperm');
        $mid = $GLOBALS['xoopsModule']->getVar('mid');

        if ($this->isNew()) {
            $groupsIdsApprove = $groupsIdsSubmit = $groupsIdsView = \array_keys($groupList);
        } else {
            $groupsIdsApprove = $grouppermHandler->getGroupIds('wgarticle_approve_catarticle', $this->getVar('id'), $mid);
            $groupsIdsSubmit  = $grouppermHandler->getGroupIds('wgarticle_submit_catarticle', $this->getVar('id'), $mid);
            $groupsIdsView    = $grouppermHandler->getGroupIds('wgarticle_view_catarticle', $this->getVar('id'), $mid);
        }

        // Group 1 (Webmaster) always preselected
        foreach ([&$groupsIdsApprove, &$groupsIdsSubmit, &$groupsIdsView] as &$ids) {
            if (!\in_array(1, \array_map('intval', $ids), true)) {
                $ids[] = 1;
            }
        }
        unset($ids);

        $groupsCanApproveCheckbox = new \XoopsFormCheckBox(\_AM_WGARTICLE_PERMISSIONS_APPROVE, 'groups_approve_catarticle[]', $groupsIdsApprove);
        $groupsCanSubmitCheckbox  = new \XoopsFormCheckBox(\_AM_WGARTICLE_PERMISSIONS_SUBMIT, 'groups_submit_catarticle[]', $groupsIdsSubmit);
        $groupsCanViewCheckbox    = new \XoopsFormCheckBox(\_AM_WGARTICLE_PERMISSIONS_VIEW, 'groups_view_catarticle[]', $groupsIdsView);

        $groupsCanApproveCheckbox->addOptionArray($groupList);
        $groupsCanSubmitCheckbox->addOptionArray($groupList);
        $groupsCanViewCheckbox->addOptionArray($groupList);

        $form->addElement($groupsCanApproveCheckbox);
        $form->addElement($groupsCanSubmitCheckbox);
        $form->addElement($groupsCanViewCheckbox);
        // To Save
        $form->addElement(new \XoopsFormHidden('op', 'save'));
        $form->addElement(new \XoopsFormHidden('start', $this->start));
        $form->addElement(new \XoopsFormHidden('limit', $this->limit));
        $form->addElement(new \XoopsFormButtonTray('', \_SUBMIT, 'submit', '', false));
        return $form;
    }

    /**
     * Get Values
     * @param string|null $keys
     * @param string|null $format
     * @param string|null $maxDepth
     * @return array
     */
    public function getValuesCategory(?string $keys = null, ?string $format = null, ?string $maxDepth = null): array
    {
        $helper  = Helper::getInstance();
        $utility = new Utility();
        $sysUtility = new \Xoops\ModuleTools\Common\SysUtility();
        $ret = $this->getValues($keys, $format, $maxDepth);
        $editorMaxchar = (int)$helper->getConfig('truncate_maxchar');
        $ret['id']                  = $this->getVar('id');
        $ret['name']                = $this->getVar('name');
        $ret['slug']                = $this->getVar('slug');
        $ret['descr_text']          = $this->getVar('descr', 'e');
        $ret['descr_short']         = $sysUtility::truncateHtml($ret['descr_text'], $editorMaxchar);
        $ret['image']               = $this->getVar('image');
        $ret['image_pos_text']      = $utility::getImagePosText((int)$ret['image_pos']);
        $ret['weight']              = $this->getVar('weight');
        $ret['date_modified_text']  = \formatTimestamp($this->getVar('date_modified'), 's');
        $ret['submitter_text']      = \XoopsUser::getUnameFromId($this->getVar('submitter'));
        return $ret;
    }

    /**
     * Returns an array representation of the object
     *
     * @return array
     */
    public function toArrayCategory(): array
    {
        $ret = [];
        $vars = $this->getVars();
        foreach (\array_keys($vars) as $var) {
            $ret[$var] = $this->getVar($var);
        }
        return $ret;
    }
}
