<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\Phrase;

/**
 * Blog authors in the database.
 */
class Author extends AbstractStoreEntity
{
    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('slova_blog_author', 'author_id');
    }

    /**
     * @inheritDoc
     */
    protected function getStoreTable(): string
    {
        return 'slova_blog_author_store';
    }

    /**
     * @inheritDoc
     */
    protected function getUrlKeyTakenMessage(): Phrase
    {
        return __('An author with this URL key already exists.');
    }

    /**
     * @inheritDoc
     */
    protected function generateUrls(int $id, string $urlKey, array $storeIds, bool $leaveRedirects): void
    {
        $this->urlRewriteGenerator->writeForAuthor($id, $urlKey, $storeIds, $leaveRedirects);
    }

    /**
     * @inheritDoc
     */
    protected function deleteUrls(int $id): void
    {
        $this->urlRewriteGenerator->deleteForAuthor($id);
    }
}
