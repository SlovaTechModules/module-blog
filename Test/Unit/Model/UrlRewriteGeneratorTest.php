<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Model;

use Magento\Framework\Serialize\Serializer\Json;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\UrlRewrite\Model\UrlFinderInterface;
use Magento\UrlRewrite\Model\UrlPersistInterface;
use Magento\UrlRewrite\Service\V1\Data\UrlRewrite;
use Magento\UrlRewrite\Service\V1\Data\UrlRewriteFactory;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\ResourceModel\Author\CollectionFactory as AuthorCollectionFactory;
use Slova\Blog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory as PostCollectionFactory;
use Slova\Blog\Model\ResourceModel\Tag\CollectionFactory as TagCollectionFactory;
use Slova\Blog\Model\Url;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * Which rewrites and redirects a save writes.
 */
class UrlRewriteGeneratorTest extends TestCase
{
    /** @var UrlRewrite[] rows found before the save */
    private array $existing = [];

    /** @var array<int,array{0:int,1:string,2:string,3:int}> store, request path, target path, redirect type */
    private array $written = [];

    /** @var array[] */
    private array $deleted = [];

    public function testNewPostGetsOneUrlPerStoreView(): void
    {
        $this->createGenerator([1, 2])->writeForPost(7, 'yoga');

        self::assertSame([
            [1, 'blog/yoga', 'blog/post/view/id/7', 0],
            [2, 'blog/yoga', 'blog/post/view/id/7', 0],
        ], $this->written);
    }

    public function testPostOfOneStoreViewHasNoUrlInTheOthers(): void
    {
        $this->createGenerator([1, 2])->writeForPost(7, 'yoga', [2]);

        self::assertSame([[2, 'blog/yoga', 'blog/post/view/id/7', 0]], $this->written);
    }

    public function testRenamedTagRedirectsInEveryStoreView(): void
    {
        $this->existing = [$this->createRow(1, 'blog/tag/recipe', 0), $this->createRow(2, 'blog/tag/recipe', 0)];

        $this->createGenerator([1, 2])->writeForTag(7, 'recipes');

        self::assertSame([
            [1, 'blog/tag/recipes', 'blog/tag/view/id/7', 0],
            [2, 'blog/tag/recipes', 'blog/tag/view/id/7', 0],
            [1, 'blog/tag/recipe', 'blog/tag/recipes', 301],
            [2, 'blog/tag/recipe', 'blog/tag/recipes', 301],
        ], $this->written);
    }

    public function testRenamedPublicPostRedirects(): void
    {
        $this->existing = [$this->createRow(1, 'blog/old', 0)];

        $this->createGenerator([1])->writeForPost(7, 'new', [0], true);

        self::assertSame([
            [1, 'blog/new', 'blog/post/view/id/7', 0],
            [1, 'blog/old', 'blog/new', 301],
        ], $this->written);
    }

    public function testRenamedDraftLeavesNoRedirect(): void
    {
        $this->existing = [$this->createRow(1, 'blog/old', 0)];

        $this->createGenerator([1])->writeForPost(7, 'new', [0], false);

        self::assertSame([[1, 'blog/new', 'blog/post/view/id/7', 0]], $this->written);
    }

    public function testEarlierRedirectsPointStraightToTheNewUrl(): void
    {
        $this->existing = [$this->createRow(1, 'blog/second', 0), $this->createRow(1, 'blog/first', 301)];

        $this->createGenerator([1])->writeForPost(7, 'third', [0], true);

        self::assertSame([
            [1, 'blog/third', 'blog/post/view/id/7', 0],
            [1, 'blog/second', 'blog/third', 301],
            [1, 'blog/first', 'blog/third', 301],
        ], $this->written);
    }

    public function testGoingBackToAnEarlierUrlMakesNoLoop(): void
    {
        $this->existing = [$this->createRow(1, 'blog/second', 0), $this->createRow(1, 'blog/first', 301)];

        $this->createGenerator([1])->writeForPost(7, 'first', [0], true);

        self::assertSame([
            [1, 'blog/first', 'blog/post/view/id/7', 0],
            [1, 'blog/second', 'blog/first', 301],
        ], $this->written);
    }

    public function testRedirectsOfAStoreViewThePostLeftAreDropped(): void
    {
        $this->existing = [$this->createRow(1, 'blog/yoga', 0), $this->createRow(2, 'blog/yoga', 0)];

        $this->createGenerator([1, 2])->writeForPost(7, 'yoga-2', [2], true);

        self::assertSame([
            [2, 'blog/yoga-2', 'blog/post/view/id/7', 0],
            [2, 'blog/yoga', 'blog/yoga-2', 301],
        ], $this->written);
    }

    public function testAPageTakesTheAddressOfAnOldBlogRedirect(): void
    {
        $this->createGenerator([1])->writeForPost(8, 'old');

        self::assertContains([
            'store_id' => 1,
            'request_path' => 'blog/old',
            'entity_type' => [
                'slova_blog_index', 'slova_blog_rss', 'slova_blog_post', 'slova_blog_category', 'slova_blog_author',
                'slova_blog_tag',
            ],
            'redirect_type' => 301,
        ], $this->deleted);
    }

    /**
     * Generator with these store views, prefix "blog".
     *
     * @param int[] $storeIds
     * @return UrlRewriteGenerator
     */
    private function createGenerator(array $storeIds): UrlRewriteGenerator
    {
        $persist = $this->createMock(UrlPersistInterface::class);
        $persist->method('replace')->willReturnCallback(function (array $rewrites): array {
            foreach ($rewrites as $row) {
                $this->written[] = [
                    (int)$row->getStoreId(),
                    (string)$row->getRequestPath(),
                    (string)$row->getTargetPath(),
                    (int)$row->getRedirectType(),
                ];
            }
            return $rewrites;
        });
        $persist->method('deleteByData')->willReturnCallback(function (array $data): void {
            $this->deleted[] = $data;
        });
        $finder = $this->createMock(UrlFinderInterface::class);
        $finder->method('findAllByData')->willReturnCallback(fn (): array => $this->existing);

        $rewriteFactory = $this->createMock(UrlRewriteFactory::class);
        $rewriteFactory->method('create')->willReturnCallback(fn (): UrlRewrite => $this->createRewrite());

        $stores = array_map(function (int $id): StoreInterface {
            $store = $this->createMock(StoreInterface::class);
            $store->method('getId')->willReturn($id);
            return $store;
        }, $storeIds);
        $storeManager = $this->createMock(StoreManagerInterface::class);
        $storeManager->method('getStores')->willReturn($stores);

        $url = $this->createMock(Url::class);
        $url->method('getPostRequestPath')->willReturnCallback(static fn (string $key): string => 'blog/' . $key);
        $url->method('getPostTargetPath')->willReturnCallback(static fn (int $id): string => "blog/post/view/id/$id");
        $url->method('getTagRequestPath')->willReturnCallback(static fn (string $key): string => 'blog/tag/' . $key);
        $url->method('getTagTargetPath')->willReturnCallback(static fn (int $id): string => "blog/tag/view/id/$id");

        return new UrlRewriteGenerator(
            $persist,
            $finder,
            $rewriteFactory,
            $storeManager,
            $url,
            $this->createMock(PostCollectionFactory::class),
            $this->createMock(CategoryCollectionFactory::class),
            $this->createMock(AuthorCollectionFactory::class),
            $this->createMock(TagCollectionFactory::class)
        );
    }

    private function createRow(int $storeId, string $path, int $redirectType): UrlRewrite
    {
        return $this->createRewrite()->setStoreId($storeId)->setRequestPath($path)->setRedirectType($redirectType);
    }

    private function createRewrite(): UrlRewrite
    {
        return new UrlRewrite([], new Json());
    }
}
