<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Sitemap;

use Magento\Sitemap\Model\ItemProvider\ItemProviderInterface;
use Magento\Sitemap\Model\SitemapItemInterface;
use Magento\Sitemap\Model\SitemapItemInterfaceFactory;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Slova\Blog\Model\Url;

/**
 * Pages of authors with published posts in the XML sitemap.
 */
class AuthorItemProvider implements ItemProviderInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     * @param PostCollectionFactory $postCollectionFactory
     * @param SitemapItemInterfaceFactory $itemFactory
     * @param Url $url
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly PostCollectionFactory $postCollectionFactory,
        private readonly SitemapItemInterfaceFactory $itemFactory,
        private readonly Url $url
    ) {
    }

    /**
     * @inheritDoc
     *
     * @return SitemapItemInterface[]
     */
    public function getItems($storeId): array
    {
        $storeId = (int)$storeId;
        $posts = $this->postCollectionFactory->create()
            ->addActiveFilter()
            ->addPublishedFilter()
            ->addStoreFilter($storeId)
            ->addFieldToFilter('author_id', ['notnull' => true]);
        $latest = [];
        foreach ($posts as $post) {
            $authorId = (int)$post->getData('author_id');
            $latest[$authorId] = max($latest[$authorId] ?? '', (string)$post->getUpdatedAt());
        }

        $items = [];
        foreach ($this->collectionFactory->create()->addActiveFilter()->addStoreFilter($storeId) as $author) {
            if (!isset($latest[(int)$author->getId()])) {
                continue;
            }
            $items[] = $this->itemFactory->create([
                'url' => $this->url->getAuthorRequestPath((string)$author->getUrlKey(), $storeId),
                'updatedAt' => $latest[(int)$author->getId()],
                'images' => null,
                'priority' => '0.3',
                'changeFrequency' => 'monthly',
            ]);
        }
        return $items;
    }
}
