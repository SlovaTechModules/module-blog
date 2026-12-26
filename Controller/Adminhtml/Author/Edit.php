<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Author;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Result\PageFactory;
use Slova\Blog\Controller\Adminhtml\Author;
use Slova\Blog\Model\AuthorFactory;
use Slova\Blog\Model\ResourceModel\Author as AuthorResource;

/**
 * Author form.
 */
class Edit extends Author implements HttpGetActionInterface
{
    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param AuthorFactory $authorFactory
     * @param AuthorResource $authorResource
     * @param Registry $registry
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly AuthorFactory $authorFactory,
        private readonly AuthorResource $authorResource,
        private readonly Registry $registry
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $id = (int)$this->getRequest()->getParam('author_id');
        $author = $this->authorFactory->create();
        if ($id) {
            $this->authorResource->load($author, $id);
            if (!$author->getId()) {
                $this->messageManager->addErrorMessage(__('This author no longer exists.'));
                return $this->resultRedirectFactory->create()->setPath('*/*/');
            }
        }
        $this->registry->register('slova_blog_author', $author);

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Slova_Blog::author');
        $resultPage->getConfig()->getTitle()->prepend(
            $author->getId() ? __('Edit: %1', $author->getName()) : __('New Author')
        );
        return $resultPage;
    }
}
