<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Size of the post cards outside the blog.
 */
class CardSize implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'large', 'label' => __('Large (picture above the text)')],
            ['value' => 'small', 'label' => __('Small (picture next to the text)')],
        ];
    }
}
