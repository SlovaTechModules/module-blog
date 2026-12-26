<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Author;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Slova\Blog\Model\AuthorProvider;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * An author's page: who they are and their posts.
 */
class View implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param PageFactory $resultPageFactory
     * @param ForwardFactory $resultForwardFactory
     * @param RedirectFactory $redirectFactory
     * @param AuthorProvider $authorProvider
     * @param Registry $registry
     * @param BlogUrl $blogUrl
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly PageFactory $resultPageFactory,
        private readonly ForwardFactory $resultForwardFactory,
        private readonly RedirectFactory $redirectFactory,
        private readonly AuthorProvider $authorProvider,
        private readonly Registry $registry,
        private readonly BlogUrl $blogUrl
    ) {
    }

    /**
     * Render the author, 404 if missing, disabled or not in this store view.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $author = $this->authorProvider->getById((int)$this->request->getParam('id'));
        if (!$author) {
            return $this->resultForwardFactory->create()->forward('noroute');
        }

        $urlKey = (string)$author->getUrlKey();
        if (!$this->blogUrl->isPublicRequest($this->request, $this->blogUrl->getAuthorRequestPath($urlKey))) {
            $url = $this->blogUrl->getAuthorUrl($urlKey);
            $page = (int)$this->request->getParam('p');
            return $this->redirectFactory->create()
                ->setHttpResponseCode(301)
                ->setUrl($page > 1 ? $url . '?p=' . $page : $url);
        }

        $this->registry->register('current_blog_author', $author);
        return $this->resultPageFactory->create();
    }
}
