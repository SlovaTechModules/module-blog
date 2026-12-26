<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\Config;

class ConfigTest extends TestCase
{
    /**
     * The heading above the related products follows how many are shown.
     *
     * @param array $settings
     * @param int $productCount
     * @param string $expected
     * @return void
     */
    #[DataProvider('relatedTitles')]
    public function testRelatedTitle(array $settings, int $productCount, string $expected): void
    {
        $this->assertSame($expected, $this->createConfig($settings)->getRelatedTitle($productCount));
    }

    /**
     * @return array<string,array{0:array<string,string>,1:int,2:string}>
     */
    public static function relatedTitles(): array
    {
        $one = Config::XML_RELATED_TITLE_ONE;
        $several = Config::XML_RELATED_TITLE;
        return [
            'default, one' => [[], 1, 'Product mentioned in this post'],
            'default, several' => [[], 2, 'Products mentioned in this post'],
            'both set, one' => [[$one => 'The book', $several => 'The books'], 1, 'The book'],
            'both set, several' => [[$one => 'The book', $several => 'The books'], 5, 'The books'],
            'only several set (1.1.3)' => [[$several => 'Books in this story'], 1, 'Books in this story'],
            'only one set, several shown' => [[$one => 'The book'], 2, 'Products mentioned in this post'],
        ];
    }

    /**
     * The heading of the posts on a product page follows how many there are.
     *
     * @param array $settings
     * @param int $postCount
     * @param string $expected
     * @return void
     */
    #[DataProvider('productPostsTitles')]
    public function testProductPostsTitle(array $settings, int $postCount, string $expected): void
    {
        $this->assertSame($expected, $this->createConfig($settings)->getProductPostsTitle($postCount));
    }

    /**
     * @return array<string,array{0:array<string,string>,1:int,2:string}>
     */
    public static function productPostsTitles(): array
    {
        $one = Config::XML_PRODUCT_POSTS_TITLE_ONE;
        $several = Config::XML_PRODUCT_POSTS_TITLE;
        return [
            'default, one' => [[], 1, 'Post about this product'],
            'default, several' => [[], 2, 'Posts about this product'],
            'both set, one' => [[$one => 'The story', $several => 'The stories'], 1, 'The story'],
            'both set, several' => [[$one => 'The story', $several => 'The stories'], 4, 'The stories'],
            'only several set, one shown' => [[$several => 'On the blog'], 1, 'On the blog'],
            'only one set, several shown' => [[$one => 'The story'], 2, 'Posts about this product'],
        ];
    }

    /**
     * Cards are large unless the setting says small.
     *
     * @return void
     */
    public function testCardSize(): void
    {
        $this->assertFalse($this->createConfig([])->isSmallCards());
        $this->assertFalse($this->createConfig([Config::XML_CARD_SIZE => 'large'])->isSmallCards());
        $this->assertTrue($this->createConfig([Config::XML_CARD_SIZE => 'small'])->isSmallCards());
    }

    /**
     * @param array<string,string> $settings
     * @return Config
     */
    private function createConfig(array $settings): Config
    {
        $scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturnCallback(static fn (string $path) => $settings[$path] ?? null);
        return new Config($scopeConfig);
    }
}
