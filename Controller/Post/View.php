<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Post;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Model\PostFactory;
use Slova\Blog\Model\PrimaryCategory;
use Slova\Blog\Model\ResourceModel\Post as PostResource;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * A single post. The first of its categories that visitors can see becomes the current
 * category (breadcrumbs, sidebar highlight, previous/next links).
 */
class View implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param PageFactory $resultPageFactory
     * @param ForwardFactory $resultForwardFactory
     * @param RedirectFactory $redirectFactory
     * @param PostFactory $postFactory
     * @param PostResource $postResource
     * @param PrimaryCategory $primaryCategory
     * @param Registry $registry
     * @param BlogUrl $blogUrl
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly PageFactory $resultPageFactory,
        private readonly ForwardFactory $resultForwardFactory,
        private readonly RedirectFactory $redirectFactory,
        private readonly PostFactory $postFactory,
        private readonly PostResource $postResource,
        private readonly PrimaryCategory $primaryCategory,
        private readonly Registry $registry,
        private readonly BlogUrl $blogUrl,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    /**
     * Render the post; 404 if it is missing, disabled, scheduled for later or not in this store view.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $id = (int)$this->request->getParam('id');
        $post = $this->postFactory->create();
        if ($id) {
            $this->postResource->load($post, $id);
        }
        if (!$post->getId() || (int)$post->getIsActive() !== 1
            || !$post->isVisibleInStore((int)$this->storeManager->getStore()->getId())
        ) {
            return $this->resultForwardFactory->create()->forward('noroute');
        }
        $publishedAt = (string)$post->getPublishedAt();
        if ($publishedAt !== '' && strtotime($publishedAt) > time()) {
            return $this->resultForwardFactory->create()->forward('noroute');
        }

        $urlKey = (string)$post->getUrlKey();
        if (!$this->blogUrl->isPublicRequest($this->request, $this->blogUrl->getPostRequestPath($urlKey))) {
            return $this->redirectFactory->create()
                ->setHttpResponseCode(301)
                ->setUrl($this->blogUrl->getPostUrl($urlKey));
        }

        $this->registry->register('current_blog_post', $post);

        $category = $this->primaryCategory->getForPost($post);
        if ($category) {
            $this->registry->register('current_blog_category', $category);
        }

        return $this->resultPageFactory->create();
    }
}
