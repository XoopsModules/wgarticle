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

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * wgArticle module for xoops
 *
 * @copyright    2026 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgarticle
 * @author       Goffy - Wedega Webdesign Gabor - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */
if (!\defined('XOOPS_ICONS32_PATH')) {
    \define('XOOPS_ICONS32_PATH', \XOOPS_ROOT_PATH . '/Frameworks/moduleclasses/icons/32');
}
if (!\defined('XOOPS_ICONS32_URL')) {
    \define('XOOPS_ICONS32_URL', \XOOPS_URL . '/Frameworks/moduleclasses/icons/32');
}
\define('WGARTICLE_DIRNAME', \basename(\dirname(__DIR__)));
\define('WGARTICLE_PATH', \XOOPS_ROOT_PATH . '/modules/' . \WGARTICLE_DIRNAME);
\define('WGARTICLE_URL', \XOOPS_URL . '/modules/' . \WGARTICLE_DIRNAME);
\define('WGARTICLE_ICONS_PATH', \WGARTICLE_PATH . '/assets/icons');
\define('WGARTICLE_ICONS_URL', \WGARTICLE_URL . '/assets/icons');
\define('WGARTICLE_IMAGE_PATH', \WGARTICLE_PATH . '/assets/images');
\define('WGARTICLE_IMAGE_URL', \WGARTICLE_URL . '/assets/images');
\define('WGARTICLE_UPLOAD_PATH', \XOOPS_UPLOAD_PATH . '/' . \WGARTICLE_DIRNAME);
\define('WGARTICLE_UPLOAD_URL', \XOOPS_UPLOAD_URL . '/' . \WGARTICLE_DIRNAME);
\define('WGARTICLE_UPLOAD_FILES_PATH', \WGARTICLE_UPLOAD_PATH . '/files');
\define('WGARTICLE_UPLOAD_FILES_URL', \WGARTICLE_UPLOAD_URL . '/files');
\define('WGARTICLE_UPLOAD_IMAGE_PATH', \WGARTICLE_UPLOAD_PATH . '/images');
\define('WGARTICLE_UPLOAD_IMAGE_URL', \WGARTICLE_UPLOAD_URL . '/images');
\define('WGARTICLE_ADMIN', \WGARTICLE_URL . '/admin/index.php');
$localLogo = \WGARTICLE_IMAGE_URL . '/wedega_logo.png';
// Module Information
$copyright = "<a href='https://xoops.wedega.com' title='XOOPS Project on Wedega' target='_blank'><img src='" . $localLogo . "' alt='XOOPS Project on Wedega' ></a>";
require_once \XOOPS_ROOT_PATH . '/class/xoopsrequest.php';
require_once \WGARTICLE_PATH . '/include/functions.php';
