<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Ui\Component\MassAction\Filter;
use Slova\Blog\Controller\Adminhtml\Tag;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory;

/**
 * Delete the tags selected in the grid.
 */
class MassDelete extends Tag implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param Filter $filter
     * @param CollectionFactory $collectionFactory
     * @param TagResource $tagResource
     */
    public function __construct(
        Context $context,
        private readonly Filter $filter,
        private readonly CollectionFactory $collectionFactory,
        private readonly TagResource $tagResource
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $count = 0;
        foreach ($this->filter->getCollection($this->collectionFactory->create()) as $tag) {
            $this->tagResource->delete($tag);
            $count++;
        }
        $this->messageManager->addSuccessMessage(__('A total of %1 tag(s) have been deleted.', $count));
        return $this->resultRedirectFactory->create()->setPath('*/*/');
    }
}
