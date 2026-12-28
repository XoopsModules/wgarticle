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

use XoopsModules\Wgarticle;
use XoopsModules\Wgarticle\Constants;

\defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Class Object PermissionHandler
 */
class PermissionHandler extends \XoopsPersistableObjectHandler
{
    /**
     * Constructor
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
    }

    /**
     * @private function getPerm
     * returns right to for given permission
     * @param string $permName
     * @param int $constantPerm
     * @return bool
     */
    private function getPerm(string $permName, int $constantPerm)
    {
        global $xoopsUser;

        $moduleDirName = \basename(\dirname(__DIR__));
        /** @var XoopsModuleHandler $module_handler */
        $module_handler = xoops_getHandler('module');
        $xoopsModule    = $module_handler->getByDirname($moduleDirName);

        $currentuid = 0;
        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($xoopsModule->mid())) {
                return true;
            }
            $currentuid = $xoopsUser->uid();
        }

        $grouppermHandler = \xoops_getHandler('groupperm');
        $mid = $xoopsModule->mid();
        $memberHandler = \xoops_getHandler('member');
        if (0 == $currentuid) {
            $my_group_ids = [\XOOPS_GROUP_ANONYMOUS];
        } else {
            $my_group_ids = $memberHandler->getGroupsByUser($currentuid);
        }
        if ($grouppermHandler->checkRight($permName, $constantPerm, $my_group_ids, $mid)) {
            return true;
        }

        return false;
    }

    /**
     * @public function permGlobalApprove
     * returns right for global approve
     *
     * @return bool
     */
    public function getPermGlobalApprove(): bool
    {
        global $xoopsUser;

        $moduleDirName = \basename(\dirname(__DIR__));
        /** @var XoopsModuleHandler $module_handler */
        $module_handler = xoops_getHandler('module');
        $xoopsModule    = $module_handler->getByDirname($moduleDirName);
        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($xoopsModule->mid())) {
                return true;
            }
        }
        return $this->getPerm('wgarticle_global',Constants::PERM_GLOBAL_APPROVE);
    }

    /**
     * @public function permGlobalSubmit
     * returns right for global submit
     *
     * @return bool
     */
    public function getPermGlobalSubmit(): bool
    {
        global $xoopsUser;

        if ($this->getPermGlobalApprove()) {
            return true;
        }

        $moduleDirName = \basename(\dirname(__DIR__));
        /** @var XoopsModuleHandler $module_handler */
        $module_handler = xoops_getHandler('module');
        $xoopsModule    = $module_handler->getByDirname($moduleDirName);

        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($xoopsModule->mid())) {
                return true;
            }
        }
        return $this->getPerm('wgarticle_global',Constants::PERM_GLOBAL_SUBMIT);
    }

    /**
     * @public function permGlobalView
     * returns right for global view
     *
     * @return bool
     */
    public function getPermGlobalView(): bool
    {
        global $xoopsUser;

        if ($this->getPermGlobalSubmit()) {
            // includes also check for getPermGlobalApprove
            return true;
        }

        $moduleDirName = \basename(\dirname(__DIR__));
        /** @var XoopsModuleHandler $module_handler */
        $module_handler = xoops_getHandler('module');
        $xoopsModule    = $module_handler->getByDirname($moduleDirName);

        if (isset($xoopsUser) && \is_object($xoopsUser)) {
            if ($xoopsUser->isAdmin($xoopsModule->mid())) {
                return true;
            }
        }
        return $this->getPerm('wgarticle_global',Constants::PERM_GLOBAL_VIEW);
    }

    /**
     * get permission to approve category
     * global category permission, not linked with a specific category
     *
     * @return bool
     */
    public function getPermCategoryApprove(): bool
    {
        if ($this->getPermGlobalApprove()) {
            return true;
        }

        return $this->getPerm('wgarticle_approve_category',Constants::PERM_CATEGORY_APPROVE);
    }

    /**
     * get permission to submit/edit category
     * global category permission, not linked with a specific category
     *
     * @return bool
     */
    public function getPermCategorySubmit(): bool
    {
        if ($this->getPermGlobalSubmit()) {
            // includes also check for getPermGlobalApprove
            return true;
        }

        return $this->getPerm('wgarticle_submit_category',Constants::PERM_CATEGORY_SUBMIT);
    }

    /**
     * get permission to view category
     * permission is linked with a specific category
     *
     * @param  int $catId
     * @return bool
     */
    public function getPermCategoryView(int $catId): bool
    {
        if ($this->getPermGlobalView()) {
            // includes also check for getPermGlobalApprove/getPermGlobalSubmit
            return true;
        }

        return $this->getPerm('wgarticle_view_category',$catId);
    }

    /**
     * get permission to approve category
     * if categories are used, permission is linked with a specific category
     * else global permission for articles
     *
     * @param  int $catId
     * @return bool
     */
    public function getPermArticleApprove(int $catId): bool
    {
        if ($this->getPermGlobalApprove()) {
            return true;
        }

        if ($catId > 0) {
            return $this->getPerm('wgarticle_approve_catarticle',$catId);
        } else {
            return $this->getPerm('wgarticle_article',Constants::PERM_ARTICLE_APPROVE);
        }
    }

    /**
     * get permission to submit/edit category
     * if categories are used, permission is linked with a specific category
     * else global permission for articles
     *
     * @param  int $catId
     * @return bool
     */
    public function getPermArticleSubmit(int $catId): bool
    {
        if ($this->getPermGlobalSubmit()) {
            // includes also check for getPermGlobalApprove
            return true;
        }

        if ($catId > 0) {
            return $this->getPerm('wgarticle_submit_catarticle',$catId);
        } else {
            return $this->getPerm('wgarticle_article',Constants::PERM_ARTICLE_SUBMIT);
        }
    }

    /**
     * get permission to view category
     * if categories are used, permission is linked with a specific category
     * else global permission for articles
     *
     * @param  int $catId
     * @return bool
     */
    public function getPermArticleView(int $catId): bool
    {
        if ($this->getPermGlobalView()) {
            // includes also check for getPermGlobalApprove/getPermGlobalSubmit
            return true;
        }

        if ($catId > 0) {
            return $this->getPerm('wgarticle_view_catarticle',$catId);
        } else {
            return $this->getPerm('wgarticle_article',Constants::PERM_ARTICLE_VIEW);
        }
    }
}
