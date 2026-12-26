<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block\Head;

use Magento\Framework\View\Element\Template;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * The link in <head> by which feed readers find the blog's RSS feed.
 */
class RssLink extends Template
{
    /**
     * @param Template\Context $context
     * @param BlogUrl $blogUrl
     * @param Config $config
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        private readonly BlogUrl $blogUrl,
        private readonly Config $config,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @inheritDoc
     */
    protected function _toHtml()
    {
        if (!$this->config->isRssEnabled()) {
            return '';
        }
        return sprintf(
            '<link rel="alternate" type="application/rss+xml" title="%s" href="%s">' . "\n",
            $this->_escaper->escapeHtml($this->config->getTitle()),
            $this->_escaper->escapeUrl($this->blogUrl->getRssUrl())
        );
    }
}
