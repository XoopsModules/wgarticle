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

use Xoops\ModuleTools\Common;

require_once \dirname(__DIR__) . '/preloads/autoloader.php';
require_once __DIR__ . '/header.php';

// Template Index
$templateMain = 'wgarticle_admin_index.tpl';

// InfoBox Statistics
$adminObject->addInfoBox(\_AM_WGARTICLE_STATISTICS);
if ((bool)$helper->getConfig('use_categories')) {
    $countCategory = $categoryHandler->getCount();
    $adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGARTICLE_THEREARE_CATEGORY . '</label>', $countCategory));
}
$countArticle = $articleHandler->getCount();
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGARTICLE_THEREARE_ARTICLE . '</label>', $countArticle));

// Upload Folders
$folder = [];
$configurator = new Common\Configurator($helper->path());
if ($configurator->uploadFolders && \is_array($configurator->uploadFolders)) {
    foreach (\array_keys($configurator->uploadFolders) as $i) {
        $folder[] = $configurator->uploadFolders[$i];
    }
}
// Uploads Folders Created
if ($folder) {
    foreach (\array_keys($folder) as $i) {
        $adminObject->addConfigBoxLine($folder[$i], 'folder');
        $adminObject->addConfigBoxLine([$folder[$i], '777'], 'chmod');
    }
}

// Render Index
$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('index.php'));
if ($helper->getConfig('displaySampleButton')) {
    \xoops_loadLanguage('admin/modulesadmin', 'system');
    require_once \dirname(__DIR__) . '/testdata/index.php';
    $adminObject->addItemButton(\constant('_CO_WGARTICLE_ADD_SAMPLEDATA'), '../testdata/index.php?op=load');
    $adminObject->addItemButton(\constant('_CO_WGARTICLE_SAVE_SAMPLEDATA'), '../testdata/index.php?op=save');
//    $adminObject->addItemButton(\constant('_CO_WGARTICLE'_EXPORT_SCHEMA'), '../testdata/index.php?op=exportschema');
    $GLOBALS['xoopsTpl']->assign('buttons',  $adminObject->renderButton('left'));
}
$GLOBALS['xoopsTpl']->assign('index', $adminObject->renderIndex());

require_once __DIR__ . '/footer.php';
