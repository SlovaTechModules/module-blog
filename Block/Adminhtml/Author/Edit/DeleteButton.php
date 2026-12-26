<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block\Adminhtml\Author\Edit;

use Magento\Framework\Escaper;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

/**
 * "Delete Author", on a saved author.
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
        $id = (int)$this->registry->registry('slova_blog_author')?->getId();
        if (!$id) {
            return [];
        }
        return [
            'label' => __('Delete Author'),
            'class' => 'delete',
            'on_click' => sprintf(
                "deleteConfirm('%s', '%s', {data: {}})",
                $this->escaper->escapeJs(
                    (string)__('Are you sure you want to delete this author? Their posts stay, without an author.')
                ),
                $this->urlBuilder->getUrl('slova_blog/author/delete', ['author_id' => $id])
            ),
            'sort_order' => 20,
        ];
    }
}
