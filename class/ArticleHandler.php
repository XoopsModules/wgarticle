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

use XoopsModules\Wgarticle\{
    SeoHelper,
    Constants
};


/**
 * Class Object Handler Article
 */
class ArticleHandler extends \XoopsPersistableObjectHandler
{
    /**
     * Constructor
     *
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
        parent::__construct($db, 'wgarticle_article', Article::class, 'id', 'title');
    }

    /**
     * @param bool $isNew
     *
     * @return object
     */
    public function create($isNew = true): object
    {
        return parent::create($isNew);
    }

    /**
     * retrieve a field
     *
     * @param int|null $id field id
     * @param array|null $fields
     * @return \XoopsObject|null reference to the {@link Get} object
     */
    public function get($id = null, $fields = null): ?\XoopsObject
    {
        return parent::get($id, $fields);
    }

    /**
     * get inserted id
     *
     * @return int reference to the {@link Get} object
     */
    public function getInsertId(): int
    {
        return $this->db->getInsertId();
    }

    /**
     * Get Count Article in the database
     * @param string $sort
     * @param string $order
     * @return int
     */
    public function getCountArticle(string $sort = 'weight ASC, id', string $order = 'ASC'): int
    {
        $crCountArticle = new \CriteriaCompo();
        $crCountArticle = $this->getArticleCriteria($crCountArticle, 0, 0, $sort, $order);
        return $this->getCount($crCountArticle);
    }

    /**
     * Get sort and order for articles
     * 
     * @param int $sort
     * @return array
     */
    public function getArticleSortByValue(int $sort): array
    {
        switch ($sort) {
            case Constants::SORT_WEIGHT_ASC:
                $sort = 'weight';
                $order ='ASC';
                break;
            case Constants::SORT_WEIGHT_DESC:
                $sort = 'weight';
                $order ='DESC';
                break;
            case Constants::SORT_MODIFIED_ASC:
                $sort = 'date_modified';
                $order ='ASC';
                break;
            case Constants::SORT_MODIFIED_DESC:
                $sort = 'date_modified';
                $order ='DESC';
                break;
            case Constants::SORT_CREATED_ASC:
                $sort = 'date_created';
                $order ='ASC';
                break;
            case Constants::SORT_CREATED_DESC:
                $sort = 'date_created';
                $order ='DESC';
                break;
            case 0:
            default:
                $sort = 'id';
                $order ='ASC';
                break;
        }

        return ['sort' => $sort, 'order' => $order];
    }

    /**
     * Get Criteria Article
     * @param        $crArticle
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return \CriteriaCompo
     */
    private function getArticleCriteria($crArticle, int $start, int $limit, string $sort, string $order): \CriteriaCompo
    {
        if ($limit > 0) {
            $crArticle->setStart($start);
            $crArticle->setLimit($limit);
        }
        $crArticle->setSort($sort);
        $crArticle->setOrder($order);
        return $crArticle;
    }

    /**
     * Get max value of article weight
     *
     * @return int
     */
    public function getMaxArticleWeight(): int
    {
        global $xoopsDB;

        $sql = 'SELECT max(weight) FROM ' . $xoopsDB->prefix('wgarticle_article');

        $result = $xoopsDB->query($sql);
        if (!$xoopsDB->isResultSet($result) || !($result instanceof \mysqli_result)) {
            throw new \RuntimeException(
                \sprintf(_DB_QUERY_ERROR, $sql) . $xoopsDB->error(),
                E_USER_ERROR,
            );
        }
        if (false !== ($row = $xoopsDB->fetchRow($result))) {
            return (int)$row[0];
        }

        return 0;
    }

    /**
     * Get article id by id or slug
     * if new article return 0
     * if id > 0 return the value of id
     * else detect id by slug
     *
     * @param int $id
     * @param string $slug
     * @return int
     */
    public function getArticleId(int $id, string $slug): int
    {
        if ($id > 0) {
            return $id;
        }
        if (0 === $id && '' === $slug) {
            return 0;
        }

        return SeoHelper::getIdBySlug(Constants::TABLE_ARTICLE, $slug);
    }
}
