<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Model\AbstractModel;
use Slova\Blog\Api\Data\TagInterface;

/**
 * A tag: a word that brings together the posts about the same thing.
 *
 * A tag belongs to no store view. Each store view shows it with the posts visitors can see there,
 * and not at all when there are none.
 */
class Tag extends AbstractModel implements IdentityInterface
{
    /** @var string */
    protected $_eventPrefix = 'slova_blog_tag';

    /**
     * @inheritDoc
     */
    protected function _construct()
    {
        $this->_init(\Slova\Blog\Model\ResourceModel\Tag::class);
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        return [
            TagInterface::CACHE_TAG,
            TagInterface::CACHE_TAG . '_' . $this->getId(),
        ];
    }
}
