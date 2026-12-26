<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\ViewModel;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\HyvaTheme;
use Slova\Blog\ViewModel\Style;

class StyleTest extends TestCase
{
    public function testHyvaKeepsTheStylesAsTheyAre(): void
    {
        $css = '.a { margin: 0 0 1.5rem; }';
        self::assertSame($css, $this->style(true)->css($css));
    }

    #[DataProvider('lumaCss')]
    public function testLumaGetsPixels(string $css, string $expected): void
    {
        self::assertSame($expected, $this->style(false)->css($css));
    }

    /**
     * @return array<string,string[]>
     */
    public static function lumaCss(): array
    {
        return [
            'several values' => ['margin: 0 0 1.5rem;', 'margin: 0 0 24px;'],
            'no leading zero' => ['gap: .5rem 1rem', 'gap: 8px 16px'],
            'fraction' => ['padding: 0.0625rem', 'padding: 1px'],
            'negative' => ['margin: -1rem', 'margin: -16px'],
            'em and px stay' => ['margin: 1.5em 0 2px', 'margin: 1.5em 0 2px'],
            'custom property' => ['--slova-blog-radius: 0.75rem;', '--slova-blog-radius: 12px;'],
        ];
    }

    public function testDefaultAccentFollowsTheTheme(): void
    {
        self::assertSame('#1d4ed8', $this->style(true)->getDefaultAccent());
        self::assertSame('#1979c3', $this->style(false)->getDefaultAccent());
    }

    private function style(bool $isHyva): Style
    {
        $theme = $this->createStub(HyvaTheme::class);
        $theme->method('isActive')->willReturn($isHyva);
        return new Style($this->createStub(Config::class), $theme);
    }
}
