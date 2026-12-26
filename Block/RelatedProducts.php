<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block;

use Magento\Catalog\Block\Product\AbstractProduct;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\Url\Helper\Data as UrlHelper;

/**
 * The products of a post, under its content. The parent block (PostView) supplies them.
 *
 * Two templates: post/related-hyva.phtml (Hyvä's product cards in its slider; set in
 * hyva_slova_blog_post_view.xml) and post/related.phtml (Luma's product cards in a grid).
 */
class RelatedProducts extends AbstractProduct
{
    /**
     * @param Context $context
     * @param UrlHelper $urlHelper
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly UrlHelper $urlHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Products in the order they were entered.
     *
     * @return Product[]
     */
    public function getProducts(): array
    {
        $post = $this->getParentBlock();
        return $post instanceof PostView ? $post->getRelatedProducts() : [];
    }

    /**
     * Heading (setting).
     *
     * @return string
     */
    public function getHeading(): string
    {
        $post = $this->getParentBlock();
        return $post instanceof PostView ? $post->getRelatedTitle() : '';
    }

    /**
     * URL and fields of a product's Add to Cart form.
     *
     * @param Product $product
     * @return array{action:string,data:array<string,mixed>}
     */
    public function getAddToCartPostParams(Product $product): array
    {
        $url = (string)$this->getAddToCartUrl($product, ['_escape' => false]);
        return [
            'action' => $url,
            'data' => [
                'product' => (int)$product->getEntityId(),
                ActionInterface::PARAM_NAME_URL_ENCODED => $this->urlHelper->getEncodedUrl($url),
            ],
        ];
    }

    /**
     * Whether products can be added to a wish list.
     *
     * @return bool
     */
    public function isWishlistAllowed(): bool
    {
        return (bool)$this->_wishlistHelper->isAllow();
    }

    /**
     * Post data (JSON) of the Add to Compare link.
     *
     * @param Product $product
     * @return string
     */
    public function getComparePostData(Product $product): string
    {
        return (string)$this->_compareProduct->getPostDataParams($product);
    }
}
