<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\Phrase;

/**
 * Blog categories in the database.
 */
class Category extends AbstractStoreEntity
{
    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('slova_blog_category', 'category_id');
    }

    /**
     * Published posts of every category, keyed by category id.
     *
     * @param int|null $storeId only posts shown in this store view
     * @return array<int,int>
     */
    public function getPostCounts(?int $storeId = null): array
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from(
                ['cat_link' => $this->getTable('slova_blog_post_category')],
                ['category_id', 'cnt' => 'COUNT(*)']
            )
            ->join(
                ['post' => $this->getTable('slova_blog_post')],
                'post.post_id = cat_link.post_id AND post.is_active = 1'
                . ' AND (post.published_at IS NULL OR post.published_at <= NOW())',
                []
            )
            ->group('cat_link.category_id');
        if ($storeId !== null) {
            $select->where('post.post_id IN (?)', new \Zend_Db_Expr(
                (string)$connection->select()
                    ->from($this->getTable('slova_blog_post_store'), ['post_id'])
                    ->where('store_id IN (?)', [0, $storeId])
            ));
        }

        return array_map('intval', $connection->fetchPairs($select));
    }

    /**
     * @inheritDoc
     */
    protected function getStoreTable(): string
    {
        return 'slova_blog_category_store';
    }

    /**
     * @inheritDoc
     */
    protected function getUrlKeyTakenMessage(): Phrase
    {
        return __('A category with this URL key already exists.');
    }

    /**
     * @inheritDoc
     */
    protected function generateUrls(int $id, string $urlKey, array $storeIds, bool $leaveRedirects): void
    {
        $this->urlRewriteGenerator->writeForCategory($id, $urlKey, $storeIds, $leaveRedirects);
    }

    /**
     * @inheritDoc
     */
    protected function deleteUrls(int $id): void
    {
        $this->urlRewriteGenerator->deleteForCategory($id);
    }
}
