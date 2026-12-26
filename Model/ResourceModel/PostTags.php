<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory;
use Slova\Blog\Model\Tag;
use Slova\Blog\Model\TagFactory;
use Slova\Blog\Model\TagNames;

/**
 * The tags of posts. A post is given names; a name that is new becomes a tag.
 */
class PostTags
{
    private const TABLE = 'slova_blog_post_tag';

    /**
     * @param ResourceConnection $resourceConnection
     * @param CollectionFactory $collectionFactory
     * @param TagFactory $tagFactory
     * @param TagResource $tagResource
     * @param TagNames $tagNames
     */
    public function __construct(
        private readonly ResourceConnection $resourceConnection,
        private readonly CollectionFactory $collectionFactory,
        private readonly TagFactory $tagFactory,
        private readonly TagResource $tagResource,
        private readonly TagNames $tagNames
    ) {
    }

    /**
     * Tags of a post, in the order they were typed.
     *
     * @param int $postId
     * @return Tag[]
     */
    public function getForPost(int $postId): array
    {
        return $postId ? array_values($this->collectionFactory->create()->addPostFilter($postId)->getItems()) : [];
    }

    /**
     * Tags by name; one that does not exist yet comes back without an id (a post being previewed).
     *
     * @param string[] $names
     * @return Tag[]
     */
    public function find(array $names): array
    {
        $tags = [];
        $ids = $this->tagResource->getIdsByComparableName();
        foreach ($this->tagNames->clean($names) as $name) {
            $tag = $this->tagFactory->create();
            $id = $ids[$this->tagNames->getComparable($name)] ?? 0;
            if ($id) {
                $this->tagResource->load($tag, $id);
            }
            $tags[] = $tag->getId() ? $tag : $tag->setData('name', $name);
        }
        return $tags;
    }

    /**
     * Replace the tags of a post; new names become tags.
     *
     * @param int $postId
     * @param string[] $names
     * @return void
     */
    public function save(int $postId, array $names): void
    {
        $rows = [];
        foreach ($this->find($names) as $position => $tag) {
            if (!$tag->getId()) {
                $this->tagResource->save($tag);
            }
            $rows[] = ['post_id' => $postId, 'tag_id' => (int)$tag->getId(), 'position' => $position];
        }

        $connection = $this->resourceConnection->getConnection();
        $table = $this->resourceConnection->getTableName(self::TABLE);
        $connection->delete($table, ['post_id = ?' => $postId]);
        if ($rows) {
            $connection->insertMultiple($table, $rows);
        }
    }
}
