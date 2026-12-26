<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * A new store view gets the URLs of the blog right away.
 */
class AddStoreViewUrls implements ObserverInterface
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
    public function execute(Observer $observer): void
    {
        $this->urlRewriteGenerator->regenerateAll();
    }
}
