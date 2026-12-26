<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Sitemap;

use Magento\Framework\DB\Select;
use Magento\Sitemap\Model\ItemProvider\ItemProviderInterface;
use Magento\Sitemap\Model\SitemapItemInterface;
use Magento\Sitemap\Model\SitemapItemInterfaceFactory;
use Slova\Blog\Api\Data\TagInterface;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory;
use Slova\Blog\Model\Url;

/**
 * Tag pages in the XML sitemap: only the ones search engines may index, with enough posts.
 */
class TagItemProvider implements ItemProviderInterface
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
        $latest = $this->getLatestUpdates($storeId);
        if (!$latest) {
            return [];
        }

        $items = [];
        $tags = $this->collectionFactory->create()->addFieldToFilter('tag_id', ['in' => array_keys($latest)]);
        foreach ($tags as $tag) {
            $items[] = $this->itemFactory->create([
                'url' => $this->url->getTagRequestPath((string)$tag->getUrlKey(), $storeId),
                'updatedAt' => $latest[(int)$tag->getId()],
                'images' => null,
                'priority' => '0.3',
                'changeFrequency' => 'monthly',
            ]);
        }
        return $items;
    }

    /**
     * When the newest change of a tag's posts was, for tags with enough posts in this store view.
     *
     * @param int $storeId
     * @return array<int,string> by tag id
     */
    private function getLatestUpdates(int $storeId): array
    {
        $posts = $this->postCollectionFactory->create()
            ->addActiveFilter()
            ->addPublishedFilter()
            ->addStoreFilter($storeId);
        $select = $posts->getSelect()
            ->reset(Select::COLUMNS)
            ->join(
                ['tag_link' => $posts->getTable('slova_blog_post_tag')],
                'tag_link.post_id = main_table.post_id',
                ['tag_id', 'updated_at' => new \Zend_Db_Expr('MAX(main_table.updated_at)')]
            )
            ->group('tag_link.tag_id')
            ->having('COUNT(*) >= ?', TagInterface::MIN_POSTS_TO_INDEX);
        return array_map('strval', $posts->getConnection()->fetchPairs($select));
    }
}
