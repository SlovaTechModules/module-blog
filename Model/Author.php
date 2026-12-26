<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Slova\Blog\Api\Data\AuthorInterface;

/**
 * A blog author.
 */
class Author extends AbstractStoreEntity implements IdentityInterface
{
    /** @var string */
    protected $_eventPrefix = 'slova_blog_author';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(\Slova\Blog\Model\ResourceModel\Author::class);
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        return [
            AuthorInterface::CACHE_TAG,
            AuthorInterface::CACHE_TAG . '_' . $this->getId(),
        ];
    }

    /**
     * Profiles elsewhere on the web (one per line in the form), only http(s) addresses.
     *
     * @return string[]
     */
    public function getProfileLinks(): array
    {
        return self::splitLinks((string)$this->getData(AuthorInterface::LINKS))['valid'];
    }

    /**
     * Sort the lines of the links field into web addresses and the rest.
     *
     * @param string $links
     * @return array{valid:string[],invalid:string[]}
     */
    public static function splitLinks(string $links): array
    {
        $result = ['valid' => [], 'invalid' => []];
        foreach (array_filter(array_map('trim', preg_split('/\s+/', $links) ?: [])) as $link) {
            $isUrl = preg_match('#^https?://#i', $link) && filter_var($link, FILTER_VALIDATE_URL) !== false;
            $result[$isUrl ? 'valid' : 'invalid'][] = $link;
        }
        return array_map(static fn (array $list): array => array_values(array_unique($list)), $result);
    }
}
