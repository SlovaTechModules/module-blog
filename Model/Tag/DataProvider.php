<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Tag;

use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory;

/**
 * Data of the tag form.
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
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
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
        foreach ($this->collection->getItems() as $tag) {
            $this->loadedData[(int)$tag->getId()] = $tag->getData();
        }

        // What was typed before a save that failed.
        $persisted = $this->dataPersistor->get('slova_blog_tag');
        if (!empty($persisted['tag_id'])) {
            $this->loadedData[(int)$persisted['tag_id']] = $persisted;
            $this->dataPersistor->clear('slova_blog_tag');
        }
        return $this->loadedData;
    }
}
