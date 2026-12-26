<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Magento\UrlRewrite\Model\OptionProvider;
use Magento\UrlRewrite\Model\UrlFinderInterface;
use Magento\UrlRewrite\Model\UrlPersistInterface;
use Magento\UrlRewrite\Service\V1\Data\UrlRewrite;
use Magento\UrlRewrite\Service\V1\Data\UrlRewriteFactory;
use Slova\Blog\Api\Data\AuthorInterface;
use Slova\Blog\Api\Data\CategoryInterface;
use Slova\Blog\Api\Data\PostInterface;
use Slova\Blog\Api\Data\TagInterface;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory as AuthorCollectionFactory;
use Slova\Blog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory as TagCollectionFactory;

/**
 * Keeps the url_rewrite rows of the blog home, feed, posts, categories, authors and tags in
 * line with each store view's URL prefixes.
 *
 * A public URL that changes (a new URL key or prefix) leaves a permanent redirect (301) to the
 * new one. Redirects always point straight to the current URL, however often it changes.
 *
 * The writeFor…() methods were generateFor…($id, $urlKey) until 1.1.3. They have more parameters
 * now, and a new name: a proxy of this class generated for 1.1.3 would not load otherwise, and
 * bin/magento would stop before setup:upgrade could replace it.
 */
class UrlRewriteGenerator
{
    public const ENTITY_TYPE_INDEX = 'slova_blog_index';
    public const ENTITY_TYPE_RSS = 'slova_blog_rss';

    private const ENTITY_TYPES = [
        self::ENTITY_TYPE_INDEX,
        self::ENTITY_TYPE_RSS,
        PostInterface::ENTITY_TYPE,
        CategoryInterface::ENTITY_TYPE,
        AuthorInterface::ENTITY_TYPE,
        TagInterface::ENTITY_TYPE,
    ];

    /**
     * @param UrlPersistInterface $urlPersist
     * @param UrlFinderInterface $urlFinder
     * @param UrlRewriteFactory $urlRewriteFactory
     * @param StoreManagerInterface $storeManager
     * @param Url $urlHelper
     * @param PostCollectionFactory $postCollectionFactory
     * @param CategoryCollectionFactory $categoryCollectionFactory
     * @param AuthorCollectionFactory $authorCollectionFactory
     * @param TagCollectionFactory $tagCollectionFactory
     */
    public function __construct(
        private readonly UrlPersistInterface $urlPersist,
        private readonly UrlFinderInterface $urlFinder,
        private readonly UrlRewriteFactory $urlRewriteFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly Url $urlHelper,
        private readonly PostCollectionFactory $postCollectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly AuthorCollectionFactory $authorCollectionFactory,
        private readonly TagCollectionFactory $tagCollectionFactory
    ) {
    }

    /**
     * Write the URLs of one post.
     *
     * @param int $postId
     * @param string $urlKey
     * @param int[] $storeIds store views that show it; [0] = all
     * @param bool $leaveRedirects whether its old URLs redirect to the new ones
     * @return void
     */
    public function writeForPost(
        int $postId,
        string $urlKey,
        array $storeIds = [Store::DEFAULT_STORE_ID],
        bool $leaveRedirects = false
    ): void {
        $this->replaceForEntity(
            PostInterface::ENTITY_TYPE,
            $postId,
            fn (int $storeId): string => $this->urlHelper->getPostRequestPath($urlKey, $storeId),
            $this->urlHelper->getPostTargetPath($postId),
            $storeIds,
            $leaveRedirects
        );
    }

    /**
     * Write the URLs of one category.
     *
     * @param int $categoryId
     * @param string $urlKey
     * @param int[] $storeIds store views that show it; [0] = all
     * @param bool $leaveRedirects whether its old URLs redirect to the new ones
     * @return void
     */
    public function writeForCategory(
        int $categoryId,
        string $urlKey,
        array $storeIds = [Store::DEFAULT_STORE_ID],
        bool $leaveRedirects = false
    ): void {
        $this->replaceForEntity(
            CategoryInterface::ENTITY_TYPE,
            $categoryId,
            fn (int $storeId): string => $this->urlHelper->getCategoryRequestPath($urlKey, $storeId),
            $this->urlHelper->getCategoryTargetPath($categoryId),
            $storeIds,
            $leaveRedirects
        );
    }

    /**
     * Write the URLs of one author.
     *
     * @param int $authorId
     * @param string $urlKey
     * @param int[] $storeIds store views that show it; [0] = all
     * @param bool $leaveRedirects whether its old URLs redirect to the new ones
     * @return void
     */
    public function writeForAuthor(
        int $authorId,
        string $urlKey,
        array $storeIds = [Store::DEFAULT_STORE_ID],
        bool $leaveRedirects = false
    ): void {
        $this->replaceForEntity(
            AuthorInterface::ENTITY_TYPE,
            $authorId,
            fn (int $storeId): string => $this->urlHelper->getAuthorRequestPath($urlKey, $storeId),
            $this->urlHelper->getAuthorTargetPath($authorId),
            $storeIds,
            $leaveRedirects
        );
    }

    /**
     * Write the URLs of one tag, in every store view; its old ones redirect.
     *
     * @param int $tagId
     * @param string $urlKey
     * @return void
     */
    public function writeForTag(int $tagId, string $urlKey): void
    {
        $this->replaceForEntity(
            TagInterface::ENTITY_TYPE,
            $tagId,
            fn (int $storeId): string => $this->urlHelper->getTagRequestPath($urlKey, $storeId),
            $this->urlHelper->getTagTargetPath($tagId),
            [Store::DEFAULT_STORE_ID],
            true
        );
    }

    /**
     * Write the URLs of the blog home and its feed, in every store view whose prefix differs
     * from the front name.
     *
     * @return void
     */
    public function generateForIndex(): void
    {
        $this->replaceForEntity(
            self::ENTITY_TYPE_INDEX,
            0,
            fn (int $storeId): string => $this->urlHelper->getIndexRequestPath($storeId),
            $this->urlHelper->getIndexTargetPath(),
            [Store::DEFAULT_STORE_ID],
            true
        );
        $this->replaceForEntity(
            self::ENTITY_TYPE_RSS,
            0,
            fn (int $storeId): string => $this->urlHelper->getRssRequestPath($storeId),
            $this->urlHelper->getRssTargetPath(),
            [Store::DEFAULT_STORE_ID],
            true
        );
    }

    /**
     * Rebuild every blog URL, e.g. after a URL prefix changed or a store view was added.
     *
     * @return array{posts:int,categories:int,authors:int,tags:int}
     */
    public function regenerateAll(): array
    {
        $this->generateForIndex();

        $posts = 0;
        foreach ($this->postCollectionFactory->create() as $post) {
            if ((string)$post->getUrlKey() !== '') {
                $this->writeForPost(
                    (int)$post->getId(),
                    (string)$post->getUrlKey(),
                    $post->getStoreIds(),
                    (int)$post->getIsActive() === 1
                );
                $posts++;
            }
        }

        $categories = 0;
        foreach ($this->categoryCollectionFactory->create() as $category) {
            if ((string)$category->getUrlKey() !== '') {
                $this->writeForCategory(
                    (int)$category->getId(),
                    (string)$category->getUrlKey(),
                    $category->getStoreIds(),
                    (int)$category->getIsActive() === 1
                );
                $categories++;
            }
        }

        $authors = 0;
        foreach ($this->authorCollectionFactory->create() as $author) {
            if ((string)$author->getUrlKey() !== '') {
                $this->writeForAuthor(
                    (int)$author->getId(),
                    (string)$author->getUrlKey(),
                    $author->getStoreIds(),
                    (int)$author->getIsActive() === 1
                );
                $authors++;
            }
        }

        $tags = 0;
        foreach ($this->tagCollectionFactory->create() as $tag) {
            $this->writeForTag((int)$tag->getId(), (string)$tag->getUrlKey());
            $tags++;
        }

        return ['posts' => $posts, 'categories' => $categories, 'authors' => $authors, 'tags' => $tags];
    }

    /**
     * Delete the URLs of a post.
     *
     * @param int $postId
     * @return void
     */
    public function deleteForPost(int $postId): void
    {
        $this->deleteForEntity(PostInterface::ENTITY_TYPE, $postId);
    }

    /**
     * Delete the URLs of a category.
     *
     * @param int $categoryId
     * @return void
     */
    public function deleteForCategory(int $categoryId): void
    {
        $this->deleteForEntity(CategoryInterface::ENTITY_TYPE, $categoryId);
    }

    /**
     * Delete the URLs of an author.
     *
     * @param int $authorId
     * @return void
     */
    public function deleteForAuthor(int $authorId): void
    {
        $this->deleteForEntity(AuthorInterface::ENTITY_TYPE, $authorId);
    }

    /**
     * Delete the URLs of a tag.
     *
     * @param int $tagId
     * @return void
     */
    public function deleteForTag(int $tagId): void
    {
        $this->deleteForEntity(TagInterface::ENTITY_TYPE, $tagId);
    }

    /**
     * Replace an entity's rewrites with one per store view that shows it, plus the redirects
     * from its earlier URLs.
     *
     * A store view whose request path equals the target needs no rewrite (the blog home
     * with the default prefix), so none is written there.
     *
     * @param string $entityType
     * @param int $entityId
     * @param callable(int):string $requestPathForStore
     * @param string $targetPath
     * @param int[] $storeIds
     * @param bool $leaveRedirects
     * @return void
     */
    private function replaceForEntity(
        string $entityType,
        int $entityId,
        callable $requestPathForStore,
        string $targetPath,
        array $storeIds,
        bool $leaveRedirects
    ): void {
        $paths = [];
        foreach ($this->storeManager->getStores() as $store) {
            $storeId = (int)$store->getId();
            if (array_intersect([Store::DEFAULT_STORE_ID, $storeId], $storeIds)) {
                $paths[$storeId] = $requestPathForStore($storeId);
            }
        }

        $rewrites = [];
        foreach ($paths as $storeId => $requestPath) {
            if ($requestPath !== $targetPath) {
                $rewrites[] = $this->createRewrite($entityType, $entityId, $storeId, $requestPath, $targetPath);
            }
        }
        foreach ($this->getEarlierPaths($entityType, $entityId, $leaveRedirects) as [$storeId, $earlierPath]) {
            if (isset($paths[$storeId]) && $paths[$storeId] !== $earlierPath) {
                $rewrites[] = $this->createRewrite(
                    $entityType,
                    $entityId,
                    $storeId,
                    $earlierPath,
                    $paths[$storeId],
                    OptionProvider::PERMANENT
                );
            }
        }

        $this->deleteForEntity($entityType, $entityId);
        foreach ($paths as $storeId => $requestPath) {
            $this->freePath($storeId, $requestPath);
        }
        if ($rewrites) {
            $this->urlPersist->replace($rewrites);
        }
    }

    /**
     * Paths the entity had until now and that must redirect: its current ones when it was
     * public, and always the ones that already redirect.
     *
     * @param string $entityType
     * @param int $entityId
     * @param bool $includeCurrent
     * @return array<int,array{0:int,1:string}> store id and path
     */
    private function getEarlierPaths(string $entityType, int $entityId, bool $includeCurrent): array
    {
        $earlier = [];
        $rows = $this->urlFinder->findAllByData([
            UrlRewrite::ENTITY_TYPE => $entityType,
            UrlRewrite::ENTITY_ID => $entityId,
        ]);
        foreach ($rows as $row) {
            if ($includeCurrent || (int)$row->getRedirectType() !== 0) {
                $earlier[] = [(int)$row->getStoreId(), (string)$row->getRequestPath()];
            }
        }
        return $earlier;
    }

    /**
     * A page wins over an old redirect: when a new post takes a URL that another one left
     * behind, that redirect goes.
     *
     * @param int $storeId
     * @param string $requestPath
     * @return void
     */
    private function freePath(int $storeId, string $requestPath): void
    {
        $this->urlPersist->deleteByData([
            UrlRewrite::STORE_ID => $storeId,
            UrlRewrite::REQUEST_PATH => $requestPath,
            UrlRewrite::ENTITY_TYPE => self::ENTITY_TYPES,
            UrlRewrite::REDIRECT_TYPE => OptionProvider::PERMANENT,
        ]);
    }

    /**
     * One url_rewrite row.
     *
     * @param string $entityType
     * @param int $entityId
     * @param int $storeId
     * @param string $requestPath
     * @param string $targetPath
     * @param int $redirectType
     * @return UrlRewrite
     */
    private function createRewrite(
        string $entityType,
        int $entityId,
        int $storeId,
        string $requestPath,
        string $targetPath,
        int $redirectType = 0
    ): UrlRewrite {
        /** @var UrlRewrite $rewrite */
        $rewrite = $this->urlRewriteFactory->create();
        return $rewrite->setEntityType($entityType)
            ->setEntityId($entityId)
            ->setRequestPath($requestPath)
            ->setTargetPath($targetPath)
            ->setRedirectType($redirectType)
            ->setStoreId($storeId)
            ->setIsAutogenerated($redirectType === 0 ? 1 : 0);
    }

    /**
     * Delete all rewrites of an entity.
     *
     * @param string $entityType
     * @param int $entityId
     * @return void
     */
    private function deleteForEntity(string $entityType, int $entityId): void
    {
        $this->urlPersist->deleteByData([
            UrlRewrite::ENTITY_ID => $entityId,
            UrlRewrite::ENTITY_TYPE => $entityType,
        ]);
    }
}
