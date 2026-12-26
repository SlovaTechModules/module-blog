<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Block\PostList;

/**
 * An author as a schema.org Person: the "author" of a post's structured data and the subject
 * of the author page.
 */
class AuthorSchema
{
    /**
     * @param Url $blogUrl
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly Url $blogUrl,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Person data; empty fields are left out.
     *
     * @param Author $author
     * @return array<string,mixed>
     */
    public function getPerson(Author $author): array
    {
        $url = $this->blogUrl->getAuthorUrl((string)$author->getUrlKey());
        $photo = PostList::resolveImagePath((string)$author->getPhoto());
        return array_filter([
            '@type' => 'Person',
            '@id' => $url . '#person',
            'name' => (string)$author->getName(),
            'url' => $url,
            'jobTitle' => (string)$author->getJobTitle(),
            'image' => $photo !== ''
                ? $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . $photo
                : '',
            'sameAs' => $author->getProfileLinks(),
        ]);
    }
}
