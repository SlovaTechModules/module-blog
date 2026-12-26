<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Author;

use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Slova\Blog\Model\Form\ImageField;
use Slova\Blog\Model\Form\StoreField;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory;

/**
 * Data of the author form.
 */
class DataProvider extends AbstractDataProvider
{
    /** @var array|null */
    private ?array $loadedData = null;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param ImageField $imageField
     * @param StoreField $storeField
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly ImageField $imageField,
        private readonly StoreField $storeField,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * @inheritDoc
     */
    public function getMeta(): array
    {
        $meta = $this->storeField->addMeta(parent::getMeta());
        return $this->imageField->addGallery($meta, ['general' => ['photo']]);
    }

    /**
     * @inheritDoc
     */
    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        $this->loadedData = [];
        foreach ($this->collection->getItems() as $author) {
            $data = $author->getData();
            $data['store_ids'] = $this->storeField->getValue($author);
            $data['photo'] = $this->imageField->getValue((string)$author->getPhoto());
            $this->loadedData[(int)$author->getId()] = $data;
        }
        if (!$this->loadedData) {
            // Text, not numbers: the form's switches compare strictly and would show "No".
            $this->loadedData[''] = ['is_active' => '1', 'store_ids' => ['0']];
        }

        // What was typed before a save that failed.
        $persisted = $this->dataPersistor->get('slova_blog_author');
        if (!empty($persisted)) {
            $this->loadedData[(int)($persisted['author_id'] ?? 0) ?: ''] = $persisted;
            $this->dataPersistor->clear('slova_blog_author');
        }
        return $this->loadedData;
    }
}
