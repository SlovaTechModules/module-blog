<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Slova\Blog\Controller\Adminhtml\Tag;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\TagFactory;

/**
 * Tag form. There is no empty one: tags are created by typing them in a post.
 */
class Edit extends Tag implements HttpGetActionInterface
{
    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param TagFactory $tagFactory
     * @param TagResource $tagResource
     * @param Registry $registry
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly TagFactory $tagFactory,
        private readonly TagResource $tagResource,
        private readonly Registry $registry
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $tag = $this->tagFactory->create();
        $this->tagResource->load($tag, (int)$this->getRequest()->getParam('tag_id'));
        if (!$tag->getId()) {
            $this->messageManager->addErrorMessage(__('This tag no longer exists.'));
            return $this->resultRedirectFactory->create()->setPath('*/*/');
        }
        $this->registry->register('slova_blog_tag', $tag);

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Slova_Blog::tag');
        $resultPage->getConfig()->getTitle()->prepend(__('Edit: %1', $tag->getName()));
        return $resultPage;
    }
}
