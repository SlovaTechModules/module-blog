<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Author;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Slova\Blog\Controller\Adminhtml\Author;
use Slova\Blog\Model\AuthorFactory;
use Slova\Blog\Model\ResourceModel\Author as AuthorResource;

/**
 * Delete an author; their posts stay, without an author.
 */
class Delete extends Author implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param AuthorFactory $authorFactory
     * @param AuthorResource $authorResource
     */
    public function __construct(
        Context $context,
        private readonly AuthorFactory $authorFactory,
        private readonly AuthorResource $authorResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $author = $this->authorFactory->create();
        $this->authorResource->load($author, (int)$this->getRequest()->getParam('author_id'));
        if (!$author->getId()) {
            $this->messageManager->addErrorMessage(__('This author no longer exists.'));
            return $resultRedirect->setPath('*/*/');
        }
        try {
            $this->authorResource->delete($author);
            $this->messageManager->addSuccessMessage(__('The author has been deleted.'));
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }
        return $resultRedirect->setPath('*/*/');
    }
}
