<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Form;

use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Model\AbstractStoreEntity;

/**
 * The "Store View" field of the admin forms.
 */
class StoreField
{
    /**
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Hide the field when the installation has only one store view: there is nothing to choose.
     *
     * @param array $meta
     * @return array
     */
    public function addMeta(array $meta): array
    {
        if ($this->storeManager->hasSingleStore()) {
            $meta['general']['children']['store_ids']['arguments']['data']['config']['visible'] = false;
        }
        return $meta;
    }

    /**
     * Field value of an entity.
     *
     * @param AbstractStoreEntity $entity
     * @return string[]
     */
    public function getValue(AbstractStoreEntity $entity): array
    {
        return array_map('strval', $entity->getStoreIds());
    }
}
