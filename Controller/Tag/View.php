<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Tag;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\Tag;
use Slova\Blog\Model\TagFactory;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * The posts of a tag.
 */
class View implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param PageFactory $resultPageFactory
     * @param ForwardFactory $resultForwardFactory
     * @param RedirectFactory $redirectFactory
     * @param TagFactory $tagFactory
     * @param TagResource $tagResource
     * @param PostCollectionFactory $postCollectionFactory
     * @param StoreManagerInterface $storeManager
     * @param Registry $registry
     * @param BlogUrl $blogUrl
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly PageFactory $resultPageFactory,
        private readonly ForwardFactory $resultForwardFactory,
        private readonly RedirectFactory $redirectFactory,
        private readonly TagFactory $tagFactory,
        private readonly TagResource $tagResource,
        private readonly PostCollectionFactory $postCollectionFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly Registry $registry,
        private readonly BlogUrl $blogUrl
    ) {
    }

    /**
     * Render the tag; 404 if it is missing or has no posts in this store view.
     *
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        $tag = $this->tagFactory->create();
        $this->tagResource->load($tag, (int)$this->request->getParam('id'));
        if (!$tag->getId() || !$this->hasPosts($tag)) {
            return $this->resultForwardFactory->create()->forward('noroute');
        }

        $urlKey = (string)$tag->getUrlKey();
        if (!$this->blogUrl->isPublicRequest($this->request, $this->blogUrl->getTagRequestPath($urlKey))) {
            $url = $this->blogUrl->getTagUrl($urlKey);
            $page = (int)$this->request->getParam('p');
            return $this->redirectFactory->create()
                ->setHttpResponseCode(301)
                ->setUrl($page > 1 ? $url . '?p=' . $page : $url);
        }

        $this->registry->register('current_blog_tag', $tag);
        return $this->resultPageFactory->create();
    }

    /**
     * Whether visitors of the current store view can see a post with this tag.
     *
     * @param Tag $tag
     * @return bool
     */
    private function hasPosts(Tag $tag): bool
    {
        return $this->postCollectionFactory->create()
            ->addActiveFilter()
            ->addPublishedFilter()
            ->addStoreFilter((int)$this->storeManager->getStore()->getId())
            ->addTagFilter((int)$tag->getId())
            ->getSize() > 0;
    }
}
