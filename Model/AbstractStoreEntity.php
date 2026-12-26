<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\Model\AbstractModel;
use Magento\Store\Model\Store;

/**
 * A post, category or author: shown in the store views it is assigned to (0 = all of them).
 */
abstract class AbstractStoreEntity extends AbstractModel
{
    /**
     * Store view ids; [0] = all store views.
     *
     * @return int[]
     */
    public function getStoreIds(): array
    {
        if (!$this->hasData('store_ids')) {
            $id = (int)$this->getId();
            $this->setData('store_ids', $id ? $this->getResource()->getStoreIds($id) : [Store::DEFAULT_STORE_ID]);
        }
        return array_map('intval', (array)$this->getData('store_ids'));
    }

    /**
     * Whether visitors of a store view can see it (when it is active).
     *
     * @param int $storeId
     * @return bool
     */
    public function isVisibleInStore(int $storeId): bool
    {
        return (bool)array_intersect([Store::DEFAULT_STORE_ID, $storeId], $this->getStoreIds());
    }
}
