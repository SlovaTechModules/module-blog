<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Grid;

use Magento\Framework\Data\Collection\Db\FetchStrategyInterface as FetchStrategy;
use Magento\Framework\Data\Collection\EntityFactoryInterface as EntityFactory;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;
use Psr\Log\LoggerInterface as Logger;
use Slova\Blog\Model\ResourceModel\StoreLink;

/**
 * An admin grid with a Store View column and filter.
 */
abstract class AbstractCollection extends SearchResult
{
    /**
     * @param EntityFactory $entityFactory
     * @param Logger $logger
     * @param FetchStrategy $fetchStrategy
     * @param EventManager $eventManager
     * @param StoreLink $storeLink
     * @param string $mainTable
     * @param string $resourceModel
     * @param string $storeTable link table entity → store view
     * @param string $entityField entity id column
     */
    public function __construct(
        EntityFactory $entityFactory,
        Logger $logger,
        FetchStrategy $fetchStrategy,
        EventManager $eventManager,
        private readonly StoreLink $storeLink,
        string $mainTable,
        string $resourceModel,
        private readonly string $storeTable,
        private readonly string $entityField
    ) {
        parent::__construct($entityFactory, $logger, $fetchStrategy, $eventManager, $mainTable, $resourceModel);
    }

    /**
     * The Store View filter; every other filter as usual.
     *
     * @param array|string $field
     * @param string|int|array|null $condition
     * @return $this
     */
    public function addFieldToFilter($field, $condition = null)
    {
        if ($field !== 'store_id') {
            return parent::addFieldToFilter($field, $condition);
        }
        $value = is_array($condition) ? reset($condition) : $condition;
        $storeId = (int)(is_array($value) ? reset($value) : $value);
        $this->storeLink->addFilter(
            $this->getSelect(),
            $this->storeTable,
            $this->entityField,
            $storeId,
            'main_table.' . $this->entityField
        );
        return $this;
    }

    /**
     * Add the store ids, as Magento's Store View column expects them.
     *
     * @return $this
     */
    protected function _afterLoad()
    {
        parent::_afterLoad();
        $ids = array_map('intval', $this->getColumnValues($this->entityField));
        $storeIds = $this->storeLink->getStoreIdsByEntity($this->storeTable, $this->entityField, $ids);
        foreach ($this->_items as $item) {
            $item->setData('store_id', $storeIds[(int)$item->getData($this->entityField)] ?? []);
        }
        return $this;
    }
}
