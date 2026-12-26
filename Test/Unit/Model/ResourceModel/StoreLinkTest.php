<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Model\ResourceModel;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Model\ResourceModel\StoreLink;

/**
 * Store view ids as they come from forms, imports and code.
 */
class StoreLinkTest extends TestCase
{
    /**
     * @param mixed $input
     * @param int[] $expected
     */
    #[DataProvider('storeIdsProvider')]
    public function testNormalize(mixed $input, array $expected): void
    {
        self::assertSame($expected, StoreLink::normalize($input));
    }

    public static function storeIdsProvider(): array
    {
        return [
            'nothing' => [null, []],
            'empty text' => ['', []],
            'empty list' => [[], []],
            'form values' => [['3', '1', '3'], [1, 3]],
            'text' => ['2,1', [1, 2]],
            'all store views wins' => [['2', '0'], [0]],
            'one id' => [2, [2]],
        ];
    }
}
