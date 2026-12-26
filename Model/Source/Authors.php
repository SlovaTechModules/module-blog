<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory;

/**
 * Authors, for the post form and the posts grid.
 */
class Authors implements OptionSourceInterface
{
    /**
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->collectionFactory->create()->setOrder('name', 'ASC') as $author) {
            $options[] = ['value' => (string)$author->getId(), 'label' => (string)$author->getName()];
        }
        return $options;
    }
}
