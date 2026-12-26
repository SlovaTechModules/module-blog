<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Observer;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * A deleted product leaves the posts it was listed under.
 *
 * Done here and not by a foreign key: on Adobe Commerce catalog_product_entity has one row per
 * scheduled update, so entity_id is not unique there and cannot be referenced.
 */
class RemoveDeletedProduct implements ObserverInterface
{
    /**
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        private readonly ResourceConnection $resourceConnection
    ) {
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer): void
    {
        $product = $observer->getEvent()->getData('product');
        $productId = $product ? (int)$product->getId() : 0;
        if ($productId) {
            $this->resourceConnection->getConnection()->delete(
                $this->resourceConnection->getTableName('slova_blog_post_product'),
                ['product_id = ?' => $productId]
            );
        }
    }
}
