<?php
declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Slova\Blog\Api\Data\PostInterface;

class Post extends AbstractStoreEntity implements IdentityInterface
{
    protected $_eventPrefix = 'slova_blog_post';

    protected function _construct()
    {
        $this->_init(\Slova\Blog\Model\ResourceModel\Post::class);
    }

    public function getIdentities(): array
    {
        $tags = [
            PostInterface::CACHE_TAG,
            PostInterface::CACHE_TAG . '_' . $this->getId(),
        ];
        // Set by a save or delete: also the products taken out of the post.
        foreach ($this->getData('affected_product_ids') ?? $this->getProductIds() as $productId) {
            $tags[] = PostInterface::PRODUCT_CACHE_TAG . '_' . (int)$productId;
        }
        return $tags;
    }

    public function getCategoryIds(): array
    {
        if (!$this->hasData('category_ids')) {
            $ids = $this->getResource()->getCategoryIds((int)$this->getId());
            $this->setData('category_ids', $ids);
        }
        return (array)$this->getData('category_ids');
    }

    /**
     * Tags, in the order they were typed. When the names were given ("tag_names": a preview or
     * a post being saved), one that is not a tag yet has no id.
     *
     * @return Tag[]
     */
    public function getTags(): array
    {
        if (!$this->hasData('tag_models')) {
            $this->setData('tag_models', $this->hasData('tag_names')
                ? $this->getResource()->findTags((array)$this->getData('tag_names'))
                : $this->getResource()->getTags((int)$this->getId()));
        }
        return (array)$this->getData('tag_models');
    }

    public function getProductIds(): array
    {
        if (!$this->hasData('product_ids')) {
            $ids = $this->getResource()->getProductIds((int)$this->getId());
            $this->setData('product_ids', $ids);
        }
        return (array)$this->getData('product_ids');
    }
}
