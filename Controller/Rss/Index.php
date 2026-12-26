<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Rss;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\LayoutFactory;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * The blog's RSS feed. Built by a layout block (slova_blog_rss_index.xml), so the page cache
 * keeps it and refreshes it when a post changes, as any other blog page.
 */
class Index implements HttpGetActionInterface
{
    /**
     * @param HttpRequest $request
     * @param LayoutFactory $resultLayoutFactory
     * @param ForwardFactory $resultForwardFactory
     * @param RedirectFactory $redirectFactory
     * @param Config $config
     * @param BlogUrl $blogUrl
     */
    public function __construct(
        private readonly HttpRequest $request,
        private readonly LayoutFactory $resultLayoutFactory,
        private readonly ForwardFactory $resultForwardFactory,
        private readonly RedirectFactory $redirectFactory,
        private readonly Config $config,
        private readonly BlogUrl $blogUrl
    ) {
    }

    /**
     * Render the feed; 404 when it is switched off; any other way in goes to its public URL.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        if (!$this->config->isRssEnabled()) {
            return $this->resultForwardFactory->create()->forward('noroute');
        }
        if (trim((string)$this->request->getOriginalPathInfo(), '/') !== $this->blogUrl->getRssRequestPath()) {
            return $this->redirectFactory->create()
                ->setHttpResponseCode(301)
                ->setUrl($this->blogUrl->getRssUrl());
        }
        $result = $this->resultLayoutFactory->create();
        $result->setHeader('Content-Type', 'application/rss+xml; charset=UTF-8', true);
        return $result;
    }
}
