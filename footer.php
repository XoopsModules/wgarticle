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

use XoopsModules\Wgarticle\Constants;

/**
 * wgArticle module for xoops
 *
 * @copyright    2026 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgarticle
 * @author       Goffy - Wedega Webdesign Gabor - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */
if ($helper->getConfig('show_breadcrumbs') && \count($xoBreadcrumbs) > 0) {
    $GLOBALS['xoopsTpl']->assign('xoBreadcrumbs', $xoBreadcrumbs);
}
$GLOBALS['xoopsTpl']->assign('adv', $helper->getConfig('advertise'));

$GLOBALS['xoopsTpl']->assign('bookmarks', $helper->getConfig('bookmarks'));
$GLOBALS['xoopsTpl']->assign('fbcomments', $helper->getConfig('fbcomments'));

$GLOBALS['xoopsTpl']->assign('admin', \WGARTICLE_ADMIN);
$GLOBALS['xoopsTpl']->assign('copyright', $copyright);
// Meta description
wgarticleMetaDescription((string)$helper->getConfig('metadescription'));

// Paths
$GLOBALS['xoopsTpl']->assign('xoops_mpageurl', \WGARTICLE_URL.'/index.php');
$GLOBALS['xoopsTpl']->assign('xoops_icons32_url', \XOOPS_ICONS32_URL);
$GLOBALS['xoopsTpl']->assign('wgarticle_url', \WGARTICLE_URL);
$GLOBALS['xoopsTpl']->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);
$GLOBALS['xoopsTpl']->assign('image_pos_top',Constants::IMAGE_POS_TOP);
$GLOBALS['xoopsTpl']->assign('image_pos_left',Constants::IMAGE_POS_LEFT);
$GLOBALS['xoopsTpl']->assign('image_pos_right',Constants::IMAGE_POS_RIGHT);
$GLOBALS['xoopsTpl']->assign('image_pos_bottom',Constants::IMAGE_POS_BOTTOM);

require_once \XOOPS_ROOT_PATH . '/footer.php';
