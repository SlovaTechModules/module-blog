<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block\Adminhtml\Tag\Edit;

use Magento\Framework\Escaper;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

/**
 * "Delete Tag".
 */
class DeleteButton implements ButtonProviderInterface
{
    /**
     * @param UrlInterface $urlBuilder
     * @param Registry $registry
     * @param Escaper $escaper
     */
    public function __construct(
        private readonly UrlInterface $urlBuilder,
        private readonly Registry $registry,
        private readonly Escaper $escaper
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getButtonData(): array
    {
        $id = (int)$this->registry->registry('slova_blog_tag')?->getId();
        if (!$id) {
            return [];
        }
        return [
            'label' => __('Delete Tag'),
            'class' => 'delete',
            'on_click' => sprintf(
                "deleteConfirm('%s', '%s', {data: {}})",
                $this->escaper->escapeJs(
                    (string)__('Are you sure you want to delete this tag? Its posts stay.')
                ),
                $this->urlBuilder->getUrl('slova_blog/tag/delete', ['tag_id' => $id])
            ),
            'sort_order' => 20,
        ];
    }
}
