<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Model\ResourceModel\Category\CollectionFactory;

/**
 * The category a post page belongs to: the first of the post's categories that visitors of the
 * current store view can see. Used for the title band, breadcrumbs and previous/next links.
 */
class PrimaryCategory
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Primary category of a post, or null.
     *
     * @param Post $post
     * @return Category|null
     */
    public function getForPost(Post $post): ?Category
    {
        $ids = array_filter(array_map('intval', $post->getCategoryIds()));
        if (!$ids) {
            return null;
        }
        $categories = $this->collectionFactory->create()
            ->addActiveFilter()
            ->addStoreFilter((int)$this->storeManager->getStore()->getId())
            ->addFieldToFilter('category_id', ['in' => $ids])
            ->getItems();
        // In the order of the post's own list.
        foreach ($ids as $id) {
            if (isset($categories[$id])) {
                return $categories[$id];
            }
        }
        return null;
    }
}
