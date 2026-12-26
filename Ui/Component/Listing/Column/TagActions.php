<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

/**
 * Edit and Delete links of the tags grid.
 */
class TagActions extends Column
{
    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param UrlInterface $urlBuilder
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * @inheritDoc
     */
    public function prepareDataSource(array $dataSource): array
    {
        foreach ($dataSource['data']['items'] ?? [] as $index => $item) {
            if (!isset($item['tag_id'])) {
                continue;
            }
            $params = ['tag_id' => (int)$item['tag_id']];
            $dataSource['data']['items'][$index][$this->getData('name')] = [
                'edit' => [
                    'href' => $this->urlBuilder->getUrl('slova_blog/tag/edit', $params),
                    'label' => __('Edit'),
                ],
                'delete' => [
                    'href' => $this->urlBuilder->getUrl('slova_blog/tag/delete', $params),
                    'label' => __('Delete'),
                    'confirm' => [
                        'title' => __('Delete Tag'),
                        'message' => __(
                            'Are you sure you want to delete this tag? Its posts stay.'
                        ),
                    ],
                    'post' => true,
                ],
            ];
        }
        return $dataSource;
    }
}
