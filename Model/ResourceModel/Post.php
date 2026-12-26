<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\Context;
use Magento\Framework\Phrase;
use Slova\Blog\Model\Tag;
use Slova\Blog\Model\Url;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * Blog posts in the database, with their categories, tags and products.
 */
class Post extends AbstractStoreEntity
{
    /**
     * @param Context $context
     * @param UrlRewriteGenerator $urlRewriteGenerator
     * @param StoreLink $storeLink
     * @param PostTags $postTags
     * @param string|null $connectionName
     */
    public function __construct(
        Context $context,
        UrlRewriteGenerator $urlRewriteGenerator,
        StoreLink $storeLink,
        private readonly PostTags $postTags,
        ?string $connectionName = null
    ) {
        parent::__construct($context, $urlRewriteGenerator, $storeLink, $connectionName);
    }

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('slova_blog_post', 'post_id');
    }

    /**
     * Category ids of a post.
     *
     * @param int $postId
     * @return string[]
     */
    public function getCategoryIds(int $postId): array
    {
        $connection = $this->getConnection();
        return $connection->fetchCol(
            $connection->select()
                ->from($this->getTable('slova_blog_post_category'), ['category_id'])
                ->where('post_id = ?', $postId)
        );
    }

    /**
     * Product ids of a post, in the order they were entered.
     *
     * @param int $postId
     * @return string[]
     */
    public function getProductIds(int $postId): array
    {
        $connection = $this->getConnection();
        return $connection->fetchCol(
            $connection->select()
                ->from($this->getTable('slova_blog_post_product'), ['product_id'])
                ->where('post_id = ?', $postId)
                ->order('position ASC')
        );
    }

    /**
     * Tags of a post, in the order they were typed.
     *
     * @param int $postId
     * @return Tag[]
     */
    public function getTags(int $postId): array
    {
        return $this->postTags->getForPost($postId);
    }

    /**
     * Tags by name; one that does not exist yet has no id.
     *
     * @param string[] $names
     * @return Tag[]
     */
    public function findTags(array $names): array
    {
        return $this->postTags->find($names);
    }

    /**
     * Sibling post in the same category, ordered by effective publish date.
     *
     * @param int $postId
     * @param int $categoryId
     * @param string $direction 'prev' = older, 'next' = newer
     * @param int|null $storeId only posts shown in this store view
     * @return array{post_id:int,url_key:string,title:string}|null
     */
    public function getNeighborInCategory(
        int $postId,
        int $categoryId,
        string $direction,
        ?int $storeId = null
    ): ?array {
        $connection = $this->getConnection();
        $postTable = $this->getTable('slova_blog_post');

        $current = $connection->fetchRow(
            $connection->select()
                ->from($postTable, ['published_at', 'created_at'])
                ->where('post_id = ?', $postId)
        );
        if (!$current) {
            return null;
        }
        $effectiveDate = $current['published_at'] ?: $current['created_at'];

        $op = $direction === 'prev' ? '<' : '>';
        $order = $direction === 'prev' ? 'DESC' : 'ASC';

        $select = $connection->select()
            ->from(['p' => $postTable], ['post_id', 'url_key', 'title'])
            ->join(
                ['c' => $this->getTable('slova_blog_post_category')],
                'c.post_id = p.post_id',
                []
            )
            ->where('c.category_id = ?', $categoryId)
            ->where('p.is_active = ?', 1)
            ->where('p.published_at IS NULL OR p.published_at <= ?', gmdate('Y-m-d H:i:s'))
            ->where("COALESCE(p.published_at, p.created_at) {$op} ?", $effectiveDate)
            ->where('p.post_id != ?', $postId)
            ->order("COALESCE(p.published_at, p.created_at) {$order}")
            ->limit(1);
        if ($storeId !== null) {
            $this->addStoreFilter($select, $storeId, 'p.post_id');
        }

        $row = $connection->fetchRow($select);
        if (!$row) {
            return null;
        }
        return [
            'post_id' => (int)$row['post_id'],
            'url_key' => (string)$row['url_key'],
            'title'   => (string)$row['title'],
        ];
    }

    /**
     * @inheritDoc
     */
    protected function getStoreTable(): string
    {
        return 'slova_blog_post_store';
    }

    /**
     * @inheritDoc
     */
    protected function getUrlKeyTakenMessage(): Phrase
    {
        return __('A post with this URL key already exists.');
    }

    /**
     * @inheritDoc
     */
    protected function generateUrls(int $id, string $urlKey, array $storeIds, bool $leaveRedirects): void
    {
        $this->urlRewriteGenerator->writeForPost($id, $urlKey, $storeIds, $leaveRedirects);
    }

    /**
     * @inheritDoc
     */
    protected function deleteUrls(int $id): void
    {
        $this->urlRewriteGenerator->deleteForPost($id);
    }

    /**
     * A post is public once it is active and its publish date is reached.
     *
     * @param array $row
     * @return bool
     */
    protected function isLive(array $row): bool
    {
        return parent::isLive($row)
            && ((string)$row['published_at'] === '' || (string)$row['published_at'] <= gmdate('Y-m-d H:i:s'));
    }

    /**
     * Keep the feed's address free.
     *
     * @param AbstractModel $object
     * @return $this
     * @throws LocalizedException
     */
    protected function _beforeSave(AbstractModel $object)
    {
        if ((string)$object->getData('url_key') === Url::RSS_PATH) {
            throw new LocalizedException(
                __('The URL key "%1" is used by the RSS feed. Please choose another one.', Url::RSS_PATH)
            );
        }
        return parent::_beforeSave($object);
    }

    /**
     * Save the categories, tags and products, then the store views and URLs.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _afterSave(AbstractModel $object)
    {
        $postId = (int)$object->getId();

        if ($object->hasData('category_ids')) {
            $this->saveCategoryLinks($postId, (array)$object->getData('category_ids'));
        }

        if ($object->hasData('tag_names')) {
            $this->postTags->save($postId, (array)$object->getData('tag_names'));
            $object->unsetData('tag_models');
        }

        // Product pages list their posts: remember the products added and the ones taken out,
        // so the cached pages of both are refreshed (Post::getIdentities()).
        $productIds = $this->getProductIds($postId);
        if ($object->hasData('product_ids')) {
            $newIds = (array)$object->getData('product_ids');
            $this->saveProductLinks($postId, $newIds);
            $productIds = array_merge($productIds, $newIds);
        }
        $object->setData('affected_product_ids', array_values(array_unique(array_map('intval', $productIds))));

        return parent::_afterSave($object);
    }

    /**
     * Load the products while they are still there: their pages are refreshed after the delete.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _beforeDelete(AbstractModel $object)
    {
        $object->setData('affected_product_ids', array_map('intval', $this->getProductIds((int)$object->getId())));
        return parent::_beforeDelete($object);
    }

    /**
     * Replace the categories of a post.
     *
     * @param int $postId
     * @param array $categoryIds
     * @return void
     */
    private function saveCategoryLinks(int $postId, array $categoryIds): void
    {
        $table = $this->getTable('slova_blog_post_category');
        $connection = $this->getConnection();
        $connection->delete($table, ['post_id = ?' => $postId]);

        $rows = [];
        foreach (array_unique(array_filter(array_map('intval', $categoryIds))) as $categoryId) {
            $rows[] = ['post_id' => $postId, 'category_id' => $categoryId];
        }
        if ($rows) {
            $connection->insertMultiple($table, $rows);
        }
    }

    /**
     * Replace the products of a post.
     *
     * @param int $postId
     * @param array $productIds
     * @return void
     */
    private function saveProductLinks(int $postId, array $productIds): void
    {
        $table = $this->getTable('slova_blog_post_product');
        $connection = $this->getConnection();
        $connection->delete($table, ['post_id = ?' => $postId]);

        $rows = [];
        $position = 0;
        foreach (array_unique(array_filter(array_map('intval', $productIds))) as $productId) {
            $rows[] = ['post_id' => $postId, 'product_id' => $productId, 'position' => $position++];
        }
        if ($rows) {
            $connection->insertMultiple($table, $rows);
        }
    }
}
