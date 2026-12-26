<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml\Author;

use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Slova\Blog\Controller\Adminhtml\Author;
use Slova\Blog\Model\Author as AuthorModel;
use Slova\Blog\Model\AuthorFactory;
use Slova\Blog\Model\ImageUploader;
use Slova\Blog\Model\ResourceModel\Author as AuthorResource;
use Slova\Blog\Model\UrlKeyGenerator;

/**
 * Save an author from the admin form.
 */
class Save extends Author implements HttpPostActionInterface
{
    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param AuthorFactory $authorFactory
     * @param AuthorResource $authorResource
     * @param UrlKeyGenerator $urlKeyGenerator
     * @param ImageUploader $imageUploader
     */
    public function __construct(
        Context $context,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly AuthorFactory $authorFactory,
        private readonly AuthorResource $authorResource,
        private readonly UrlKeyGenerator $urlKeyGenerator,
        private readonly ImageUploader $imageUploader
    ) {
        parent::__construct($context);
    }

    /**
     * @inheritDoc
     */
    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        $resultRedirect = $this->resultRedirectFactory->create();
        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $id = (int)$this->getRequest()->getParam('author_id');
        $author = $this->authorFactory->create();
        if ($id) {
            $this->authorResource->load($author, $id);
            if (!$author->getId()) {
                $this->messageManager->addErrorMessage(__('This author no longer exists.'));
                return $resultRedirect->setPath('*/*/');
            }
        }

        try {
            $author->setData($this->normalize($data));
            $this->authorResource->save($author);
            $this->messageManager->addSuccessMessage(__('The author has been saved.'));
            $this->dataPersistor->clear('slova_blog_author');

            return $this->getRequest()->getParam('back')
                ? $resultRedirect->setPath('*/*/edit', ['author_id' => (int)$author->getId()])
                : $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving: %1', $e->getMessage()));
        }

        $this->dataPersistor->set('slova_blog_author', $data);
        return $resultRedirect->setPath('*/*/edit', $id ? ['author_id' => $id] : []);
    }

    /**
     * Form values → author data. Lines of the links field that are not web addresses are left
     * out, with a warning.
     *
     * @param array $data
     * @return array
     * @throws LocalizedException
     */
    private function normalize(array $data): array
    {
        if (empty($data['author_id'])) {
            unset($data['author_id']);
        }
        $data['url_key'] = $this->urlKeyGenerator->generate(
            (string)(!empty($data['url_key']) ? $data['url_key'] : ($data['name'] ?? ''))
        );
        $data['photo'] = $this->imageUploader->fromFormValue($data['photo'] ?? null);

        $links = AuthorModel::splitLinks((string)($data['links'] ?? ''));
        $data['links'] = implode("\n", $links['valid']);
        if ($links['invalid']) {
            $this->messageManager->addWarningMessage(
                __('These links are not web addresses and have been ignored: %1', implode(', ', $links['invalid']))
            );
        }
        return $data;
    }
}
