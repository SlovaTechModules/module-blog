<?php
declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Post;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'post_id';

    protected function _construct(): void
    {
        $this->_init(
            \Slova\Blog\Model\Post::class,
            \Slova\Blog\Model\ResourceModel\Post::class
        );
    }

    public function addActiveFilter(): self
    {
        $this->addFieldToFilter('is_active', 1);
        return $this;
    }

    public function addPublishedFilter(): self
    {
        $this->getSelect()->where(
            'main_table.published_at IS NULL OR main_table.published_at <= ?',
            date('Y-m-d H:i:s')
        );
        return $this;
    }

    public function addCategoryFilter(int $categoryId): self
    {
        $this->getSelect()->join(
            ['cat_link' => $this->getTable('slova_blog_post_category')],
            'cat_link.post_id = main_table.post_id',
            []
        )->where('cat_link.category_id = ?', $categoryId);
        return $this;
    }

    /**
     * Only posts shown in a store view.
     *
     * @param int $storeId
     * @return $this
     */
    public function addStoreFilter(int $storeId): self
    {
        $this->getResource()->addStoreFilter($this->getSelect(), $storeId, 'main_table.post_id');
        return $this;
    }

    /**
     * Only posts of an author.
     *
     * @param int $authorId
     * @return $this
     */
    public function addAuthorFilter(int $authorId): self
    {
        $this->addFieldToFilter('main_table.author_id', $authorId);
        return $this;
    }

    /**
     * Only posts with a tag.
     *
     * @param int $tagId
     * @return $this
     */
    public function addTagFilter(int $tagId): self
    {
        $this->getSelect()->join(
            ['tag_link' => $this->getTable('slova_blog_post_tag')],
            'tag_link.post_id = main_table.post_id',
            []
        )->where('tag_link.tag_id = ?', $tagId);
        return $this;
    }

    /**
     * Only posts that list a product.
     *
     * @param int $productId
     * @return $this
     */
    public function addProductFilter(int $productId): self
    {
        $this->getSelect()->join(
            ['product_link' => $this->getTable('slova_blog_post_product')],
            'product_link.post_id = main_table.post_id',
            []
        )->where('product_link.product_id = ?', $productId);
        return $this;
    }

    public function applyDefaultOrder(): self
    {
        $this->getSelect()->order('COALESCE(main_table.published_at, main_table.created_at) DESC');
        return $this;
    }
}
