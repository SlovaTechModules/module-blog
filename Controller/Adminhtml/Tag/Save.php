<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Tag;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Slova\Blog\Api\Data\TagInterface;
use Slova\Blog\Controller\Adminhtml\Tag;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\TagFactory;

/**
 * Save a tag from the admin form.
 */
class Save extends Tag implements HttpPostActionInterface
{
    private const FIELDS = [
        TagInterface::NAME,
        TagInterface::URL_KEY,
        TagInterface::META_TITLE,
        TagInterface::META_DESCRIPTION,
    ];

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param TagFactory $tagFactory
     * @param TagResource $tagResource
     */
    public function __construct(
        Context $context,
        private readonly DataPersistorInterface $dataPersistor,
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
        $data = (array)$this->getRequest()->getPostValue();
        $id = (int)($data['tag_id'] ?? 0);
        $resultRedirect = $this->resultRedirectFactory->create();

        $tag = $this->tagFactory->create();
        $this->tagResource->load($tag, $id);
        if (!$tag->getId()) {
            $this->messageManager->addErrorMessage(__('This tag no longer exists.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            foreach (self::FIELDS as $field) {
                $tag->setData($field, trim((string)($data[$field] ?? '')));
            }
            $this->tagResource->save($tag);
            $this->messageManager->addSuccessMessage(__('The tag has been saved.'));
            $this->dataPersistor->clear('slova_blog_tag');

            return $this->getRequest()->getParam('back')
                ? $resultRedirect->setPath('*/*/edit', ['tag_id' => $id])
                : $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving: %1', $e->getMessage()));
        }

        $this->dataPersistor->set('slova_blog_tag', $data);
        return $resultRedirect->setPath('*/*/edit', ['tag_id' => $id]);
    }
}
