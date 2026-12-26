<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Model;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\Author;

/**
 * The "Profiles Elsewhere" field: one web address per line.
 */
class AuthorTest extends TestCase
{
    /**
     * @param string $text
     * @param string[] $valid
     * @param string[] $invalid
     */
    #[DataProvider('linksProvider')]
    public function testSplitLinks(string $text, array $valid, array $invalid): void
    {
        self::assertSame(['valid' => $valid, 'invalid' => $invalid], Author::splitLinks($text));
    }

    public static function linksProvider(): array
    {
        return [
            'empty' => ['', [], []],
            'one per line, any line end' => [
                "https://example.org/a\r\nhttp://example.org/b\n",
                ['https://example.org/a', 'http://example.org/b'],
                [],
            ],
            'spaces and empty lines' => ["  https://example.org/a  \n\n", ['https://example.org/a'], []],
            'the same one twice' => ["https://example.org/a\nhttps://example.org/a", ['https://example.org/a'], []],
            'not web addresses' => [
                "javascript:alert(1)\nexample.org\nhttps://example.org/a",
                ['https://example.org/a'],
                ['javascript:alert(1)', 'example.org'],
            ],
        ];
    }
}
