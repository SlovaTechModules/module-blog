<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block;

use Magento\Catalog\Model\Product;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Slova\Blog\Api\Data\PostInterface;
use Slova\Blog\Block\Widget\LatestPosts;
use Slova\Blog\Model\CategoryFactory;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\DateFormatter;
use Slova\Blog\Model\Post;
use Slova\Blog\Model\ResourceModel\Category as CategoryResource;
use Slova\Blog\Model\ResourceModel\Post\Collection;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory;
use Slova\Blog\Model\Url as BlogUrl;
use Slova\Blog\ViewModel\Image;
use Slova\Blog\ViewModel\Style;

/**
 * On a product page: the newest posts that list the product, as the widget's cards, and the
 * older ones in a list that opens under them.
 */
class ProductPosts extends LatestPosts
{
    /** @var Post[]|null */
    private ?array $morePosts = null;

    /**
     * @param Template\Context $context
     * @param CollectionFactory $collectionFactory
     * @param CategoryFactory $categoryFactory
     * @param CategoryResource $categoryResource
     * @param BlogUrl $blogUrl
     * @param Config $config
     * @param DateFormatter $dateFormatter
     * @param Image $image
     * @param Style $style
     * @param Registry $registry
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        CollectionFactory $collectionFactory,
        CategoryFactory $categoryFactory,
        CategoryResource $categoryResource,
        BlogUrl $blogUrl,
        private readonly Config $config,
        DateFormatter $dateFormatter,
        Image $image,
        Style $style,
        private readonly Registry $registry,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $collectionFactory,
            $categoryFactory,
            $categoryResource,
            $blogUrl,
            $config,
            $dateFormatter,
            $image,
            $style,
            $data
        );
    }

    /**
     * The posts older than the ones shown as cards.
     *
     * @return Post[]
     */
    public function getMorePosts(): array
    {
        if ($this->morePosts === null) {
            $this->morePosts = [];
            $shownIds = array_map(static fn (Post $post): int => (int)$post->getId(), $this->getPosts());
            if (count($shownIds) === $this->getPostsCount()) {
                // Only a picture and a title each: the texts stay in the database.
                $collection = $this->createCollection()
                    ->addFieldToSelect(['post_id', 'title', 'url_key', 'featured_image'])
                    ->addFieldToFilter('main_table.post_id', ['nin' => $shownIds]);
                $this->morePosts = array_values($collection->getItems());
            }
        }
        return $this->morePosts;
    }

    /**
     * On phones large cards take one row, as the product page is long already.
     *
     * Small ones are low enough to stay one under the other.
     *
     * @return bool
     */
    public function isSwipedOnPhones(): bool
    {
        return !$this->isSmallCards() && count($this->getPosts()) > 1;
    }

    /**
     * Number of posts shown as cards (setting).
     *
     * @return int
     */
    public function getPostsCount(): int
    {
        return min($this->config->getProductPostsCount(), self::MAX_POSTS);
    }

    /**
     * Heading, by how many posts there are, the ones in the list that opens included (setting).
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->config->getProductPostsTitle(count($this->getPosts()) + count($this->getMorePosts()));
    }

    /**
     * No link to the whole blog: the page is about the product.
     *
     * @return string
     */
    public function getAllPostsUrl(): string
    {
        return '';
    }

    /**
     * Cache tags: the posts shown as cards, and one for "posts of this product", cleaned when a
     * post that lists it changes, or starts or stops listing it. Not the tag of every post: a new
     * post would then refresh all product pages.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        $tags = [PostInterface::PRODUCT_CACHE_TAG . '_' . $this->getProductId()];
        foreach ($this->getPosts() as $post) {
            $tags[] = PostInterface::CACHE_TAG . '_' . $post->getId();
        }
        return $tags;
    }

    /**
     * Only posts that list the product and are shown on its page.
     *
     * @param Collection $collection
     * @return void
     */
    protected function filterPosts(Collection $collection): void
    {
        $collection->addProductFilter($this->getProductId())->addFieldToFilter('main_table.show_on_product', 1);
    }

    /**
     * Id of the product shown.
     *
     * @return int
     */
    private function getProductId(): int
    {
        $product = $this->registry->registry('current_product') ?: $this->registry->registry('product');
        return $product instanceof Product ? (int)$product->getId() : 0;
    }
}
