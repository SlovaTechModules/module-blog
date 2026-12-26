<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Slova\Blog\Controller\Adminhtml\Tag;
use Slova\Blog\Model\TagFactory;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;

/**
 * Delete a tag; its posts stay.
 */
class Delete extends Tag implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param TagFactory $tagFactory
     * @param TagResource $tagResource
     */
    public function __construct(
        Context $context,
        private readonly TagFactory $tagFactory,
        private readonly TagResource $tagResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $tag = $this->tagFactory->create();
        $this->tagResource->load($tag, (int)$this->getRequest()->getParam('tag_id'));
        if (!$tag->getId()) {
            $this->messageManager->addErrorMessage(__('This tag no longer exists.'));
            return $resultRedirect->setPath('*/*/');
        }
        try {
            $this->tagResource->delete($tag);
            $this->messageManager->addSuccessMessage(__('The tag has been deleted.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $resultRedirect->setPath('*/*/');
    }
}
