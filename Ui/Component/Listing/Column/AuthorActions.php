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
 * Edit and Delete links of the authors grid.
 */
class AuthorActions extends Column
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
            if (!isset($item['author_id'])) {
                continue;
            }
            $params = ['author_id' => (int)$item['author_id']];
            $dataSource['data']['items'][$index][$this->getData('name')] = [
                'edit' => [
                    'href' => $this->urlBuilder->getUrl('slova_blog/author/edit', $params),
                    'label' => __('Edit'),
                ],
                'delete' => [
                    'href' => $this->urlBuilder->getUrl('slova_blog/author/delete', $params),
                    'label' => __('Delete'),
                    'confirm' => [
                        'title' => __('Delete Author'),
                        'message' => __(
                            'Are you sure you want to delete this author? Their posts stay, without an author.'
                        ),
                    ],
                    'post' => true,
                ],
            ];
        }
        return $dataSource;
    }
}
