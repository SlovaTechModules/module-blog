<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Post;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Slova\Blog\Model\Form\ImageField;
use Slova\Blog\Model\Form\StoreField;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory;
use Slova\Blog\Model\ResourceModel\Tag as TagResource;
use Slova\Blog\Model\Tag;

/**
 * Data of the post form.
 */
class DataProvider extends AbstractDataProvider
{
    private const IMAGE_FIELDS_BY_FIELDSET = [
        'general' => ['featured_image', 'thumbnail_mobile'],
        'intro'   => ['side_image'],
        'seo'     => ['og_image'],
    ];

    /** @var array */
    private array $loadedData = [];

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param ProductRepositoryInterface $productRepository
     * @param SearchCriteriaBuilder $searchCriteriaBuilder
     * @param ImageField $imageField
     * @param StoreField $storeField
     * @param TagResource $tagResource
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly DataPersistorInterface $dataPersistor,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly SearchCriteriaBuilder $searchCriteriaBuilder,
        private readonly ImageField $imageField,
        private readonly StoreField $storeField,
        private readonly TagResource $tagResource,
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
        $meta['general']['children']['tags']['arguments']['data']['config']['knownTags'] = $this->tagResource->getNames();
        return $this->imageField->addGallery($meta, self::IMAGE_FIELDS_BY_FIELDSET);
    }

    /**
     * @inheritDoc
     */
    public function getData(): array
    {
        if (!empty($this->loadedData)) {
            return $this->loadedData;
        }

        $items = $this->collection->getItems();
        if (!$items) {
            // Text, not numbers: the form's switches compare strictly and would show "No".
            $this->loadedData[''] = [
                'is_active'           => '1',
                'show_featured_image' => '1',
                'show_on_product'     => '1',
                'meta_robots'         => 'INDEX,FOLLOW',
                'category_ids'        => [],
                'store_ids'           => ['0'],
            ];
        }

        foreach ($items as $post) {
            $data = $this->withImageValues($post->getData());
            $data['category_ids'] = $post->getCategoryIds();
            $data['store_ids'] = $this->storeField->getValue($post);
            $data['tags'] = implode(', ', array_map(static fn (Tag $tag): string => (string)$tag->getName(), $post->getTags()));
            $data['related_skus'] = $this->productIdsToSkus($post->getProductIds());
            $this->loadedData[(int)$post->getId()] = $data;
        }

        // What was typed before a save that failed.
        $persisted = $this->dataPersistor->get('slova_blog_post');
        if (!empty($persisted)) {
            $persisted = $this->withImageValues($persisted);
            $this->loadedData[(int)($persisted['post_id'] ?? 0)] = $persisted;
            $this->dataPersistor->clear('slova_blog_post');
        }

        return $this->loadedData;
    }

    /**
     * Stored image names → values of the uploader fields.
     *
     * @param array $data
     * @return array
     */
    private function withImageValues(array $data): array
    {
        foreach (FormData::IMAGE_FIELDS as $field) {
            if (!empty($data[$field]) && !is_array($data[$field])) {
                $data[$field] = $this->imageField->getValue((string)$data[$field]);
            }
        }
        return $data;
    }

    /**
     * Product ids → "SKU, SKU".
     *
     * @param array $productIds
     * @return string
     */
    private function productIdsToSkus(array $productIds): string
    {
        if (!$productIds) {
            return '';
        }
        $criteria = $this->searchCriteriaBuilder
            ->addFilter('entity_id', $productIds, 'in')
            ->create();
        $skuById = [];
        foreach ($this->productRepository->getList($criteria)->getItems() as $product) {
            $skuById[(int)$product->getId()] = (string)$product->getSku();
        }
        // In the saved order, so saving again keeps the slider order.
        $skus = [];
        foreach ($productIds as $id) {
            if (isset($skuById[(int)$id])) {
                $skus[] = $skuById[(int)$id];
            }
        }
        return implode(', ', $skus);
    }
}
