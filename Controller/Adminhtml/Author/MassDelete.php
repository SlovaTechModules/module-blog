<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Author;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Ui\Component\MassAction\Filter;
use Slova\Blog\Controller\Adminhtml\Author;
use Slova\Blog\Model\ResourceModel\Author as AuthorResource;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory;

/**
 * Delete the authors selected in the grid.
 */
class MassDelete extends Author implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param AuthorResource $authorResource
     */
    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory,
        private readonly AuthorResource $authorResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $count = 0;
        foreach ($this->filter->getCollection($this->collectionFactory->create()) as $author) {
            $this->authorResource->delete($author);
            $count++;
        }
        $this->messageManager->addSuccessMessage(__('A total of %1 author(s) have been deleted.', $count));
        return $this->resultRedirectFactory->create()->setPath('*/*/');
    }
}
