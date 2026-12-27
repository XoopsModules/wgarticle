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

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Interface  Constants
 */
interface Constants
{
    // Constants for tables
    public const int TABLE_CATEGORY = 1;
    public const int TABLE_ARTICLE = 2;

    // Constants for status
    public const int STATUS_NONE      = 0;
    public const int STATUS_OFFLINE   = 1;
    public const int STATUS_SUBMITTED = 2;
    public const int STATUS_APPROVED  = 3;
    public const int STATUS_ONLINE    = 4;

    // Constants for permissions
    public const int PERM_GLOBAL_NONE      = 0;
    public const int PERM_GLOBAL_VIEW      = 1;
    public const int PERM_GLOBAL_SUBMIT    = 2;
    public const int PERM_GLOBAL_APPROVE   = 3;
    public const int PERM_CATEGORY_APPROVE = 4;
    public const int PERM_CATEGORY_SUBMIT  = 5;
    public const int PERM_CATEGORY_VIEW    = 6;
    public const int PERM_ARTICLE_APPROVE  = 7;
    public const int PERM_ARTICLE_SUBMIT   = 8;
    public const int PERM_ARTICLE_VIEW     = 9;

    // Constants for image position
    public const int IMAGE_POS_TOP    = 0;
    public const int IMAGE_POS_LEFT   = 1;
    public const int IMAGE_POS_RIGHT  = 2;
    public const int IMAGE_POS_BOTTOM = 3;

    // Constants for sorting
    public const int SORT_NONE          = 0;
    public const int SORT_MODIFIED_ASC  = 1;
    public const int SORT_MODIFIED_DESC = 2;
    public const int SORT_CREATED_ASC   = 3;
    public const int SORT_CREATED_DESC  = 4;
    public const int SORT_WEIGHT_ASC    = 5;
    public const int SORT_WEIGHT_DESC   = 6;
}
