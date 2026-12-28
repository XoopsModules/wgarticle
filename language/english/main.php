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

// ---------------- Main ----------------
\define('_MD_WGARTICLE_HOME', 'Home');
\define('_MD_WGARTICLE_INDEX', 'Overview wgArticle');
\define('_MD_WGARTICLE_DESC', 'This module is for doing following...');
\define('_MD_WGARTICLE_NO_PDF_LIBRARY', 'Libraries TCPDF not there yet, upload them in root/Frameworks');
\define('_MD_WGARTICLE_NO', 'No');
\define('_MD_WGARTICLE_DETAILS', 'Show details');
\define('_MD_WGARTICLE_BROKEN', 'Notify broken');
// ---------------- Contents ----------------
\define('_MD_WGARTICLE_SLUG_DESCR', 'Define a slug for SEO. For the slug only a-z and 0-9 is allowed!<br>The slug must be unique!<br>If you leave blank a valid slug will be created automatically!');
// Index
\define('_MD_WGARTICLE_INDEX_THEREARE_NO_CATEGORIES', 'There are no categories');
\define('_MD_WGARTICLE_INDEX_LATEST_CATEGORIES', 'Last categories');
\define('_MD_WGARTICLE_INDEX_THEREARE', 'There are %s articles');
\define('_MD_WGARTICLE_INDEX_THEREARE_NO_ARTICLES', 'There are no articles');
\define('_MD_WGARTICLE_INDEX_LATEST_ARTICLES', 'Last articles');
// Category
\define('_MD_WGARTICLE_CATEGORIES', 'Categories');
\define('_MD_WGARTICLE_CATEGORY', 'Category');
\define('_MD_WGARTICLE_CATEGORY_DETAILS', 'Details of category');
\define('_MD_WGARTICLE_CATEGORY_LIST', 'List of categories');
\define('_MD_WGARTICLE_CATEGORY_TITLE', 'Category title');
\define('_MD_WGARTICLE_CATEGORY_DESC', 'Category description');
\define('_MD_WGARTICLE_CATEGORY_ADD', 'Add category');
\define('_MD_WGARTICLE_CATEGORY_EDIT', 'Edit category');
\define('_MD_WGARTICLE_CATEGORY_DELETE', 'Delete category');
\define('_MD_WGARTICLE_CATEGORY_SELECT', 'Select category');
// Caption of Category
\define('_MD_WGARTICLE_CATEGORY_ID', 'Id');
\define('_MD_WGARTICLE_CATEGORY_NAME', 'Name');
\define('_MD_WGARTICLE_CATEGORY_SLUG', 'Slug');
\define('_MD_WGARTICLE_CATEGORY_DESCR', 'Description');
\define('_MD_WGARTICLE_CATEGORY_IMAGE', 'Image');
\define('_MD_WGARTICLE_CATEGORY_IMAGE_UPLOADS', 'Image in %s :');
\define('_MD_WGARTICLE_CATEGORY_WEIGHT', 'Weight');
\define('_MD_WGARTICLE_CATEGORY_DATE_MODIFIED', 'Date modified');
\define('_MD_WGARTICLE_CATEGORY_SUBMITTER', 'Submitter');
// Article
\define('_MD_WGARTICLE_ARTICLES', 'Articles');
\define('_MD_WGARTICLE_ARTICLE', 'Article');
\define('_MD_WGARTICLE_ARTICLE_ADD', 'Add article');
\define('_MD_WGARTICLE_ARTICLE_EDIT', 'Edit article');
\define('_MD_WGARTICLE_ARTICLE_DELETE', 'Delete article');
\define('_MD_WGARTICLE_ARTICLE_CLONE', 'Clone article');
\define('_MD_WGARTICLE_ARTICLE_DETAILS', 'Details of article');
\define('_MD_WGARTICLE_ARTICLE_LIST', 'List of articles');
\define('_MD_WGARTICLE_ARTICLE_DESC', 'Article description');
// Caption of Article
\define('_MD_WGARTICLE_ARTICLE_ID', 'Id');
\define('_MD_WGARTICLE_ARTICLE_CATID', 'Category Id');
\define('_MD_WGARTICLE_ARTICLE_TITLE', 'Title');
\define('_MD_WGARTICLE_ARTICLE_SLUG', 'Slug');
\define('_MD_WGARTICLE_ARTICLE_BODY', 'Body');
\define('_MD_WGARTICLE_ARTICLE_IMAGE', 'Image');
\define('_MD_WGARTICLE_ARTICLE_IMAGE_UPLOADS', 'Image in %s :');
\define('_MD_WGARTICLE_ARTICLE_STATUS', 'Status');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH', 'Date publish');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_FROM', 'from');
\define('_MD_WGARTICLE_ARTICLE_DATE_PUBLISH_TO', 'to');
\define('_MD_WGARTICLE_ARTICLE_WEIGHT', 'Weight');
\define('_MD_WGARTICLE_ARTICLE_DATE_CREATED', 'Date created');
\define('_MD_WGARTICLE_ARTICLE_DATE_MODIFIED', 'Date modified');
\define('_MD_WGARTICLE_ARTICLE_SUBMITTER', 'Submitter');
// Submit
\define('_MD_WGARTICLE_SUBMIT', 'Submit');
\define('_MD_WGARTICLE_SAVE', 'Save');
// Form
\define('_MD_WGARTICLE_FORM_OK', 'Successfully saved');
\define('_MD_WGARTICLE_FORM_DELETE_OK', 'Successfully deleted');
\define('_MD_WGARTICLE_FORM_SURE_DELETE', "Are you sure to delete: <b><span style='color : Red;'>%s </span></b>");
\define('_MD_WGARTICLE_FORM_SURE_RENEW', "Are you sure to update: <b><span style='color : Red;'>%s </span></b>");
// General
\define('_MD_WGARTICLE_FORM_UPLOAD', 'Upload file');
\define('_MD_WGARTICLE_FORM_UPLOAD_NEW', 'Upload new file: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_SIZE', 'Max file size: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_SIZE_MB', 'MB');
\define('_MD_WGARTICLE_FORM_UPLOAD_IMG_WIDTH', 'Max image width: ');
\define('_MD_WGARTICLE_FORM_UPLOAD_IMG_HEIGHT', 'Max image height: ');
\define('_MD_WGARTICLE_FORM_IMAGE_PATH', 'Files in %s :');
\define('_MD_WGARTICLE_FORM_ACTION', 'Action');
\define('_MD_WGARTICLE_FORM_EDIT', 'Modification');
\define('_MD_WGARTICLE_FORM_DELETE', 'Clear');
// Status
\define('_MD_WGARTICLE_STATUS_NONE', 'No status');
\define('_MD_WGARTICLE_STATUS_OFFLINE', 'Offline');
\define('_MD_WGARTICLE_STATUS_ONLINE', 'Online');
\define('_MD_WGARTICLE_STATUS_SUBMITTED', 'Submitted');
\define('_MD_WGARTICLE_STATUS_APPROVED', 'Approved');
//Position displaying image
\define('_MD_WGARTICLE_IMAGEPOS', 'Image position');
\define('_MD_WGARTICLE_IMAGEPOS_TOP', 'Display before body');
\define('_MD_WGARTICLE_IMAGEPOS_LEFT', 'Display on left side of body');
\define('_MD_WGARTICLE_IMAGEPOS_RIGHT', 'Display on right side of body');
\define('_MD_WGARTICLE_IMAGEPOS_BOTTOM', 'Display after body');
\define('_MD_WGARTICLE_IMAGE_FOR', 'Image for');
// ---------------- Print ----------------
\define('_MD_WGARTICLE_PRINT', 'Print');
// Errors
\define('_MD_WGARTICLE_INVALID_DATE', 'Invalid date');
\define('_MD_WGARTICLE_INVALID_PARAM', 'Invalid parameter');
\define('_MD_WGARTICLE_INVALID_CATID', 'Invalid category');
\define('_MD_WGARTICLE_NO_PERM', 'You do not have the permission to view this object');
// Admin link
\define('_MD_WGARTICLE_ADMIN', 'Admin');
// ---------------- End ----------------
