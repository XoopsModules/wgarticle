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
 * Class Object Handler Category
 */
class CategoryHandler extends \XoopsPersistableObjectHandler
{
    /** @var array|null */
    private static ?array $categoryListCache = null;

    /**
     * Constructor
     *
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
        parent::__construct($db, 'wgarticle_category', Category::class, 'id', 'name');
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
     * @param int $id field id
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
     * Get Count Category in the database
     * @param string $sort
     * @param string $order
     * @return int
     */
    public function getCountCategory(string $sort = 'id ASC, name', string $order = 'ASC'): int
    {
        $crCountCategory = new \CriteriaCompo();
        $crCountCategory = $this->getCategoryCriteria($crCountCategory, 0, 0, $sort, $order);
        return $this->getCount($crCountCategory);
    }

    /**
     * Get All Category in the database
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return array
     */
    public function getAllCategory(int $start = 0, int $limit = 0, string $sort = 'id ASC, name', string $order = 'ASC'): array
    {
        $crAllCategory = new \CriteriaCompo();
        $crAllCategory = $this->getCategoryCriteria($crAllCategory, $start, $limit, $sort, $order);
        return $this->getAll($crAllCategory);
    }

    /**
     * Get Criteria Category
     * @param        $crCategory
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return \CriteriaCompo
     */
    private function getCategoryCriteria($crCategory, int $start, int $limit, string $sort, string $order): \CriteriaCompo
    {
        if ($limit > 0) {
            $crCategory->setStart($start);
            $crCategory->setLimit($limit);
        }
        $crCategory->setSort($sort);
        $crCategory->setOrder($order);
        return $crCategory;
    }

    /**
     * Get max value of category weight
     *
     * @return int
     */
    public function getMaxCategoryWeight(): int
    {
        global $xoopsDB;

        $sql = 'SELECT max(weight) FROM ' . $xoopsDB->prefix('wgarticle_category');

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
     * Get category id by id or slug
     * if new category return 0
     * if id > 0 return the value of id
     * else detect id by slug
     *
     * @param int $id
     * @param string $slug
     * @return int
     */
    public function getCategoryId(int $id, string $slug): int
    {
        if ($id > 0) {
            return $id;
        }
        if (0 === $id && '' === $slug) {
            return 0;
        }

        return SeoHelper::getIdBySlug(Constants::TABLE_CATEGORY, $slug);
    }

    /**
     * Get list of categories (cached)
     *
     * @return array
     */
    public function getCategoryList(): array
    {
        if (self::$categoryListCache !== null) {
            return self::$categoryListCache;
        }

        $categoryList = $this->getAll();
        self::$categoryListCache = $categoryList;

        return $categoryList;
    }

    /**
     * Reset cache
     *
     */
    public function resetCategoryListCache(): void
    {
        self::$categoryListCache = null;
    }

    /**
     * @public function getForm with Category list
     *
     * @return \XoopsSimpleForm
     */
    public function getFormCategoryList(int $catId): \XoopsSimpleForm
    {
        $helper = Helper::getInstance();
        $action = $_SERVER['REQUEST_URI'];
        $categoryHandler   = $helper->getHandler('Category');
        $permissionHandler = $helper->getHandler('Permission');

        // Get Theme Form
        \xoops_load('XoopsFormLoader');
        $form = new \XoopsSimpleForm('', 'form_select', $action, 'post', true);
        $form->setExtra('enctype="multipart/form-data"');
        $catSelect = new \XoopsFormSelect(\_MD_WGARTICLE_CATEGORY_SELECT, 'catid', $catId, 5);
        $catSelect->setExtra('onchange="submit()"');
        $categoryList = $categoryHandler->getCategoryList();
        $catSelect->addOption(0, '-- ' . _AM_WGARTICLE_CATEGORY_ALL . ' --');
        // get all current existing categories
        $validIds = [0];
        foreach ($categoryList as $category) {
            $id = (int)$category->getVar('id');
            $validIds[] = $id;
            if ($permissionHandler->getPermCategoryView($id)) {
                $catSelect->addOption($id, $category->getVar('name'));
            }
        }

        // check article table whether there is a catid which isn't valid anymore
        $sql = 'SELECT DISTINCT `catid` FROM ' . $GLOBALS['xoopsDB']->prefix('wgarticle_article');
        $result = $GLOBALS['xoopsDB']->query($sql);
        if ($GLOBALS['xoopsDB']->isResultSet($result)) {
            while (false !== ($row = $GLOBALS['xoopsDB']->fetchArray($result))) {
                $articleCatId = (int)$row['catid'];
                if (!\in_array($articleCatId, $validIds, true)) {
                    $catSelect->addOption($articleCatId, \_MD_WGARTICLE_INVALID_CATID . ' (' . $articleCatId . ')');
                }
            }
        }
        $form->addElement($catSelect);

        return $form;
    }
}
