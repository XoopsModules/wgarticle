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
use XoopsModules\Wgarticle;

require_once __DIR__ . '/header.php';
require_once \XOOPS_ROOT_PATH . '/header.php';
$tcpdf = \XOOPS_ROOT_PATH.'/Frameworks/tcpdf/';
if (\file_exists($tcpdf . 'tcpdf.php')) {
    require_once $tcpdf . 'tcpdf.php';
} else {
    \redirect_header('article.php', 2, \_MD_WGARTICLE_NO_PDF_LIBRARY);
}
require_once $tcpdf . 'config/tcpdf_config.php';
// Get new template
require_once \XOOPS_ROOT_PATH . '/class/template.php';
$pdfTpl = new \XoopsTpl();

// Get requests
$artId = Request::getInt('id');
// Get Instance of Handler
$articleHandler    = $helper->getHandler('Article');
$permissionHandler = $helper->getHandler('Permission');

$articleObj = $articleHandler->get($artId);
if (!\is_object($articleObj)) {
    \redirect_header('article.php', 3, \_MD_WGARTICLE_INVALID_PARAM);
}
if (!$permissionHandler->getPermArticleView($articleObj->getVar('catid'))) {
    \redirect_header('index.php', 3, \_MD_WGARTICLE_NO_PERM);
}

$myts = MyTextSanitizer::getInstance();
$pdfTpl->assign('wgarticle_upload_url', \WGARTICLE_UPLOAD_URL);

// Set defaults
$pdfFilename = 'article.pdf';
$content     = '';

// Read data from table and create pdfData
$content .= \strip_tags($articleObj->getVar('body'));
$pdfData['date']     = \formatTimestamp($articleObj->getVar('date_modified'), 's');
$pdfData['author']   = \XoopsUser::getUnameFromId($articleObj->getVar('submitter'));
$pdfData['title']    = $articleObj->getVar('title');
$pdfData['subject']  = $articleObj->getVar('title');
$pdfData['content']  = $myts->undoHtmlSpecialChars($content);
$pdfData['fontname'] = PDF_FONT_NAME_MAIN;
$pdfData['fontsize'] = PDF_FONT_SIZE_MAIN;

// Get Config
$pdfData['creator']   = $GLOBALS['xoopsConfig']['sitename'];
$pdfData['keywords']  = $helper->getConfig('keywords');

// Defines
\define('WGARTICLE_CREATOR', $pdfData['creator']);
\define('WGARTICLE_AUTHOR', $pdfData['author']);
\define('WGARTICLE_HEADER_TITLE', $pdfData['title']);
\define('WGARTICLE_HEADER_STRING', $pdfData['subject']);
\define('WGARTICLE_HEADER_LOGO', 'logo.gif');
\define('WGARTICLE_IMAGES_PATH', \XOOPS_ROOT_PATH.'/images/');

$useCategories = (bool)$helper->getConfig('use_categories');
$categoryList  = $useCategories ? $categoryHandler->getCategoryList() : [];
// Assign customs tpl fields
$pdfTpl->assign('content_header', 'article');
$article = $articleObj->getValuesArticle($categoryList);
$pdfTpl->assign('article', $article);

// Create pdf
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, _CHARSET, false);
// Remove/add default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter();
// Set document information
$pdf->SetCreator($pdfData['creator']);
$pdf->SetAuthor($pdfData['author']);
$pdf->SetTitle($pdfData['title']);
$pdf->SetKeywords($pdfData['keywords']);
// Set default header data
$pdf->setHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, WGARTICLE_HEADER_TITLE, WGARTICLE_HEADER_STRING);
// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP + 10, PDF_MARGIN_RIGHT);
// Set auto page breaks
$pdf->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
$pdf->setHeaderMargin(PDF_MARGIN_HEADER);
$pdf->setFooterMargin(PDF_MARGIN_FOOTER);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO); //set image scale factor
// For chinese
if ('cn' == _LANGCODE) {
    $pdf->setHeaderFont(['gbsn00lp', '', $pdfData['fontsize']]);
    $pdf->SetFont('gbsn00lp', '', $pdfData['fontsize']);
    $pdf->setFooterFont(['gbsn00lp', '', $pdfData['fontsize']]);
} else {
    $pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
    $pdf->SetFont($pdfData['fontname'], '', $pdfData['fontsize']);
    $pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
}
// Set some language-dependent strings (optional)
$langFile = \XOOPS_ROOT_PATH.'/Frameworks/tcpdf/lang/eng.php';
if (\file_exists($langFile) && is_file($langFile)) {
    require_once $langFile;
    if (isset($l) && \is_array($l)) {
        $pdf->setLanguageArray($l);
    }
}
// Add Page document
$pdf->AddPage();
// Output
$template_path = \WGARTICLE_PATH . '/templates/wgarticle_article_pdf.tpl';
$content = $pdfTpl->fetch($template_path);
$pdf->writeHTMLCell($w=0, $h=0, $x='', $y='', $content, $border=0, $ln=1, $fill=0, $reseth=true, $align='', $autopadding=true);
$pdf->Output($pdfFilename);
