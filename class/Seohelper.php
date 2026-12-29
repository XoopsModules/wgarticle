<?php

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
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         GPL 2.0 or later
 * @package         wgarticle
 * @author          Goffy (xoops.wedega.com) - Email:<webmaster@wedega.com> - Website:<https://xoops.wedega.com>
 */

use XoopsModules\Wgarticle\{
    Helper,
    Constants
};

\defined('XOOPS_ROOT_PATH') || exit('Restricted access');

final class SeoHelper
{
    /**
     * create a unique slug for version
     *
     * @param int $tableId
     * @param string $title
     * @param int $id
     * @return string
     */
    public static function createUniqueSlug(int $tableId, string $title, int $id = 0): string
    {
        global $xoopsDB;

        // normalize title and convert to lower case
        $slug = trim(mb_strtolower($title, 'UTF-8'));

        $table = self::getTableById($tableId);

        if (class_exists(\Transliterator::class)) {
            /*
             * Transliteration
             * Any-Latin:
             *   Chinese, Cyrillic, Greek ....
             *
             * Latin-ASCII:
             *   é → e
             *   ä → a
             *   ñ → n
             *   ç → c
             */
            $transliterator = \Transliterator::create(
                'Any-Latin; Latin-ASCII'
            );

            if ($transliterator !== null) {
                $slug = $transliterator->transliterate($slug);
            }
        }

        /* replace non-characters/non-digits by - */
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');

        // if nothing left
        if ($slug === '') {
            $slug = 'missing_slug';
        }

        $slug = $xoopsDB->escape($slug);
        $baseSlug = $slug;
        $counter = 1;

        /* Check whether slug already exists */
        while (true) {
            if (self::checkSlugUnique($tableId, $slug, $id)) {
                break;
            } else {
                $slug = $baseSlug . '-' . $counter;
                if (strlen($slug) > 100) {
                    $slug = substr($baseSlug, 0, 100 - strlen($counter) - 1) . '-' . $counter;
                }
                $counter++;
            }
        }

        return $slug;
    }

    /**
     * check the slug uniqueness
     *
     * @param int $tableId
     * @param string $slug
     * @param int $id
     * @return bool
     */
    public static function checkSlugUnique(int $tableId, string $slug, int $id = 0): bool
    {
        global $xoopsDB;

        $table = self::getTableById($tableId);

        $sql = '
            SELECT id
            FROM ' . $table . "
            WHERE slug = '$slug'
        ";
        /* the current version should not be compared */
        if ($id > 0) {
            $sql .= ' AND id != ' . $id;
        }

        $result = $xoopsDB->query($sql);
        if (!$xoopsDB->isResultSet($result) || !($result instanceof \mysqli_result)) {
            throw new \RuntimeException(
                \sprintf(_DB_QUERY_ERROR, $sql) . $xoopsDB->error(),
                E_USER_ERROR,
            );
        }
        if ($xoopsDB->getRowsNum($result) == 0) {
            return true;
        }

        return false;
    }

    /**
     * get version id based on given slug
     *
     * @param int $tableId
     * @param string $slug
     *
     * @return int
     */
    public static function getIdBySlug(int $tableId, string $slug): int
    {
        global $xoopsDB;

        $table = self::getTableById($tableId);

        $slug = $xoopsDB->escape($slug);

        $sql = '
            SELECT id
            FROM ' . $table . "
            WHERE slug = '$slug'
        ";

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
     * get version id based on given slug
     *
     * @param int $tableId
     * @return string
     */
    private static function getTableById(int $tableId): string
    {
        global $xoopsDB;

        if (Constants::TABLE_CATEGORY === $tableId) {
            $table = $xoopsDB->prefix('wgarticle_category');
        } else {
            $table = $xoopsDB->prefix('wgarticle_article');
        }

        return $table;
    }
}
