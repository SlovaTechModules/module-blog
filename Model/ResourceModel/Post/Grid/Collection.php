<?php
declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Post\Grid;

use Magento\Framework\DB\Select;
use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

/**
 * Posts grid in the admin. Its "Published" column holds the date the storefront shows
 * and sorts by: the publish date, or the creation date when no publish date was set.
 * With the raw column, sorting and filtering did nothing for posts without a publish date.
 */
class Collection extends SearchResult
{
    private const PUBLISHED_AT = 'published_at';
    private const EFFECTIVE_DATE = 'COALESCE(main_table.published_at, main_table.created_at)';

    /**
     * @inheritdoc
     */
    protected function _initSelect()
    {
        parent::_initSelect();

        // Every column but the raw publish date, which the effective date replaces.
        $columns = array_diff(
            array_keys($this->getConnection()->describeTable($this->getMainTable())),
            [self::PUBLISHED_AT]
        );
        $this->getSelect()->reset(Select::COLUMNS)->columns($columns, 'main_table');

        // An expression field survives _initSelectFields(), unlike a plain extra column.
        $this->addExpressionFieldToSelect(self::PUBLISHED_AT, self::EFFECTIVE_DATE, []);
        // Sorting and the date-range filter go through the map, so both use the same date.
        $this->addFilterToMap(self::PUBLISHED_AT, new \Zend_Db_Expr(self::EFFECTIVE_DATE));

        return $this;
    }
}
