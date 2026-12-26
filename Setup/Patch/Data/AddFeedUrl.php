<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * The feed's URL in store views where the blog already has a prefix of its own.
 */
class AddFeedUrl implements DataPatchInterface
{
    /**
     * @param UrlRewriteGenerator $urlRewriteGenerator
     */
    public function __construct(
        private readonly UrlRewriteGenerator $urlRewriteGenerator
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $this->urlRewriteGenerator->generateForIndex();
        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies()
    {
        return [ShowInAllStoreViews::class];
    }

    /**
     * @inheritDoc
     */
    public function getAliases()
    {
        return [];
    }
}
