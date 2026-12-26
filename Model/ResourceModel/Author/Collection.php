<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Author;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Blog authors.
 */
class Collection extends AbstractCollection
{
    /** @var string */
    protected $_idFieldName = 'author_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            \Slova\Blog\Model\Author::class,
            \Slova\Blog\Model\ResourceModel\Author::class
        );
    }

    /**
     * Active authors only.
     *
     * @return $this
     */
    public function addActiveFilter(): self
    {
        $this->addFieldToFilter('is_active', 1);
        return $this;
    }

    /**
     * Only authors shown in a store view.
     *
     * @param int $storeId
     * @return $this
     */
    public function addStoreFilter(int $storeId): self
    {
        $this->getResource()->addStoreFilter($this->getSelect(), $storeId, 'main_table.author_id');
        return $this;
    }
}
