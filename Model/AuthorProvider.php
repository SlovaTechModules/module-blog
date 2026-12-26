<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Model\ResourceModel\Author as AuthorResource;

/**
 * The author of a post, when visitors of the current store view may see them.
 */
class AuthorProvider
{
    /**
     * @param AuthorFactory $authorFactory
     * @param AuthorResource $authorResource
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly AuthorFactory $authorFactory,
        private readonly AuthorResource $authorResource,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * An active author shown in the current store view, or null.
     *
     * @param int $authorId
     * @return Author|null
     */
    public function getById(int $authorId): ?Author
    {
        if (!$authorId) {
            return null;
        }
        $author = $this->authorFactory->create();
        $this->authorResource->load($author, $authorId);
        $isVisible = $author->getId()
            && (int)$author->getIsActive() === 1
            && $author->isVisibleInStore((int)$this->storeManager->getStore()->getId());
        return $isVisible ? $author : null;
    }

    /**
     * Author of a post, or null.
     *
     * Kept on the post, which several blocks of a post page read.
     *
     * @param Post $post
     * @return Author|null
     */
    public function getForPost(Post $post): ?Author
    {
        if (!$post->hasData('author_model')) {
            $post->setData('author_model', $this->getById((int)$post->getData('author_id')));
        }
        return $post->getData('author_model');
    }
}
