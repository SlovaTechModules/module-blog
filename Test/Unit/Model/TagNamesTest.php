<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Model;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\TagNames;

/**
 * Tags as typed in the post form.
 */
class TagNamesTest extends TestCase
{
    /**
     * @param string $text
     * @param string[] $names
     */
    #[DataProvider('textProvider')]
    public function testSplit(string $text, array $names): void
    {
        self::assertSame($names, (new TagNames())->split($text));
    }

    public static function textProvider(): array
    {
        return [
            'empty' => ['', []],
            'only separators' => [' , ,, ', []],
            'spaces and a leading #' => [" #recipes ,  running   shoes\n", ['recipes', 'running shoes']],
            'each tag once, as typed first' => ['Rețete rapide, retete-rapide, REȚETE RAPIDE', ['Rețete rapide']],
            'signs make another tag' => ['C, C++, C#', ['C', 'C++', 'C#']],
            'numbers' => ['2026, 5k', ['2026', '5k']],
            'other alphabets' => ['Рецепты, 料理', ['Рецепты', '料理']],
            'no letters and no signs' => ['#, -, _', []],
        ];
    }

    public function testLongNameIsCut(): void
    {
        self::assertSame(
            [str_repeat('ț', TagNames::MAX_LENGTH)],
            (new TagNames())->split(str_repeat('ț', TagNames::MAX_LENGTH + 20))
        );
    }
}
