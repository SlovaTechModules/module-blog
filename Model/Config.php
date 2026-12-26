<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * The module's settings (Stores > Configuration > Slova > Blog), read per store view.
 */
class Config
{
    public const XML_TITLE = 'slova_blog/general/title';
    public const XML_URL_PREFIX = 'slova_blog/general/url_prefix';
    public const XML_CATEGORY_URL_PREFIX = 'slova_blog/general/category_url_prefix';
    public const XML_AUTHOR_URL_PREFIX = 'slova_blog/general/author_url_prefix';
    public const XML_TAG_URL_PREFIX = 'slova_blog/general/tag_url_prefix';
    public const XML_META_TITLE = 'slova_blog/general/meta_title';
    public const XML_META_DESCRIPTION = 'slova_blog/general/meta_description';
    public const XML_POSTS_PER_PAGE = 'slova_blog/list/posts_per_page';
    public const XML_TITLE_BAND = 'slova_blog/display/title_band';
    public const XML_ACCENT_COLOR = 'slova_blog/display/accent_color';
    public const XML_CARD_IMAGE_FIT = 'slova_blog/display/card_image_fit';
    public const XML_SIDEBAR_CMS_BLOCK = 'slova_blog/display/sidebar_cms_block';
    public const XML_CARD_SIZE = 'slova_blog/display/card_size';
    public const XML_RELATED_TITLE_ONE = 'slova_blog/display/related_title_one';
    public const XML_RELATED_TITLE = 'slova_blog/display/related_title';
    public const XML_AUTHOR_BOX = 'slova_blog/display/author_box';
    public const XML_PRODUCT_POSTS_COUNT = 'slova_blog/product/posts_count';
    public const XML_PRODUCT_POSTS_TITLE_ONE = 'slova_blog/product/title_one';
    public const XML_PRODUCT_POSTS_TITLE = 'slova_blog/product/title';
    public const XML_RSS_ENABLED = 'slova_blog/rss/enabled';
    public const XML_RESPONSIVE_IMAGES = 'slova_blog/images/responsive';

    public const DEFAULT_URL_PREFIX = 'blog';
    public const DEFAULT_CATEGORY_URL_PREFIX = 'category';
    public const DEFAULT_AUTHOR_URL_PREFIX = 'author';
    public const DEFAULT_TAG_URL_PREFIX = 'tag';
    public const DEFAULT_PRODUCT_POSTS = 3;
    public const DEFAULT_POSTS_PER_PAGE = 12;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {
    }

    /**
     * Blog title; empty setting = "Blog" in the store language.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getTitle(?int $storeId = null): string
    {
        $title = $this->getString(self::XML_TITLE, $storeId);
        return $title !== '' ? $title : (string)__('Blog');
    }

    /**
     * URL path of the blog home, e.g. "blog" or "news/blog".
     *
     * @param int|null $storeId
     * @return string
     */
    public function getUrlPrefix(?int $storeId = null): string
    {
        $prefix = trim($this->getString(self::XML_URL_PREFIX, $storeId), '/');
        return $prefix !== '' ? $prefix : self::DEFAULT_URL_PREFIX;
    }

    /**
     * URL segment between the blog prefix and a category's URL key.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getCategoryUrlPrefix(?int $storeId = null): string
    {
        $prefix = trim($this->getString(self::XML_CATEGORY_URL_PREFIX, $storeId), '/');
        return $prefix !== '' ? $prefix : self::DEFAULT_CATEGORY_URL_PREFIX;
    }

    /**
     * URL segment between the blog prefix and an author's URL key.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getAuthorUrlPrefix(?int $storeId = null): string
    {
        $prefix = trim($this->getString(self::XML_AUTHOR_URL_PREFIX, $storeId), '/');
        return $prefix !== '' ? $prefix : self::DEFAULT_AUTHOR_URL_PREFIX;
    }

    /**
     * URL segment between the blog prefix and a tag's URL key.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getTagUrlPrefix(?int $storeId = null): string
    {
        $prefix = trim($this->getString(self::XML_TAG_URL_PREFIX, $storeId), '/');
        return $prefix !== '' ? $prefix : self::DEFAULT_TAG_URL_PREFIX;
    }

    /**
     * Meta title of the blog home; falls back to the blog title.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getMetaTitle(?int $storeId = null): string
    {
        $title = $this->getString(self::XML_META_TITLE, $storeId);
        return $title !== '' ? $title : $this->getTitle($storeId);
    }

    /**
     * Meta description of the blog home.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getMetaDescription(?int $storeId = null): string
    {
        return $this->getString(self::XML_META_DESCRIPTION, $storeId);
    }

    /**
     * Posts per list page.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getPostsPerPage(?int $storeId = null): int
    {
        $value = (int)$this->getString(self::XML_POSTS_PER_PAGE, $storeId);
        return $value > 0 ? $value : self::DEFAULT_POSTS_PER_PAGE;
    }

    /**
     * Whether the full-width title band is shown.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isTitleBandEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_TITLE_BAND, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Accent color (#rgb or #rrggbb), or '' to follow the theme.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getAccentColor(?int $storeId = null): string
    {
        $color = $this->getString(self::XML_ACCENT_COLOR, $storeId);
        return preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', $color) ? $color : '';
    }

    /**
     * How a card image fills its frame: "cover" (fill, cropped, top kept) or "contain"
     * (the whole image, with empty space around it when the shapes differ).
     *
     * @param int|null $storeId
     * @return string
     */
    public function getCardImageFit(?int $storeId = null): string
    {
        return $this->getString(self::XML_CARD_IMAGE_FIT, $storeId) === 'contain' ? 'contain' : 'cover';
    }

    /**
     * Whether the cards outside the blog (product pages, the widget) are small.
     *
     * Small cards have the picture next to the text, large ones above it.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isSmallCards(?int $storeId = null): bool
    {
        return $this->getString(self::XML_CARD_SIZE, $storeId) === 'small';
    }

    /**
     * Identifier of the CMS block shown in the sidebar, or ''.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getSidebarCmsBlock(?int $storeId = null): string
    {
        return $this->getString(self::XML_SIDEBAR_CMS_BLOCK, $storeId);
    }

    /**
     * Heading of the related products, for one product or for several.
     *
     * When only the heading for several is filled in, it serves for one product too: until
     * 1.1.3 it was the only one.
     *
     * @param int $productCount
     * @param int|null $storeId
     * @return string
     */
    public function getRelatedTitle(int $productCount, ?int $storeId = null): string
    {
        $several = $this->getString(self::XML_RELATED_TITLE, $storeId);
        if ($productCount === 1) {
            $title = $this->getString(self::XML_RELATED_TITLE_ONE, $storeId) ?: $several;
            return $title !== '' ? $title : (string)__('Product mentioned in this post');
        }
        return $several !== '' ? $several : (string)__('Products mentioned in this post');
    }

    /**
     * Whether the author box is shown under posts.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isAuthorBoxEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_AUTHOR_BOX, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * How many posts a product page shows as cards; the others are in a list that opens under them.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getProductPostsCount(?int $storeId = null): int
    {
        $value = (int)$this->getString(self::XML_PRODUCT_POSTS_COUNT, $storeId);
        return $value > 0 ? $value : self::DEFAULT_PRODUCT_POSTS;
    }

    /**
     * Heading of the posts on a product page, for one post or for several.
     *
     * When only the heading for several is filled in, it serves for one post too.
     *
     * @param int $postCount
     * @param int|null $storeId
     * @return string
     */
    public function getProductPostsTitle(int $postCount, ?int $storeId = null): string
    {
        $several = $this->getString(self::XML_PRODUCT_POSTS_TITLE, $storeId);
        if ($postCount === 1) {
            $title = $this->getString(self::XML_PRODUCT_POSTS_TITLE_ONE, $storeId) ?: $several;
            return $title !== '' ? $title : (string)__('Post about this product');
        }
        return $several !== '' ? $several : (string)__('Posts about this product');
    }

    /**
     * Whether the RSS feed is on.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isRssEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_RSS_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Whether images are resized and converted to WebP.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isResponsiveImagesEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_RESPONSIVE_IMAGES, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * Trimmed string value of a store-view setting.
     *
     * @param string $path
     * @param int|null $storeId
     * @return string
     */
    private function getString(string $path, ?int $storeId): string
    {
        return trim((string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId));
    }
}
