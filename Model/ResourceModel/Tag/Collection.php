<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Tag;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Blog tags.
 */
class Collection extends AbstractCollection
{
    /** @var string */
    protected $_idFieldName = 'tag_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            \Slova\Blog\Model\Tag::class,
            \Slova\Blog\Model\ResourceModel\Tag::class
        );
    }

    /**
     * Only the tags of a post, in the order they were typed.
     *
     * @param int $postId
     * @return $this
     */
    public function addPostFilter(int $postId): self
    {
        $this->getSelect()->join(
            ['post_link' => $this->getTable('slova_blog_post_tag')],
            'post_link.tag_id = main_table.tag_id',
            []
        )->where('post_link.post_id = ?', $postId)->order('post_link.position ASC');
        return $this;
    }
}
