<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Test\Unit\Cron;

use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\FlagManager;
use Magento\Framework\Stdlib\DateTime\DateTime;
use PHPUnit\Framework\TestCase;
use Slova\Blog\Cron\PublishScheduledPosts;
use Slova\Blog\Model\Post;
use Slova\Blog\Model\ResourceModel\Post\Collection;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory;

class PublishScheduledPostsTest extends TestCase
{
    private const NOW = '2026-12-25 12:00:00';

    public function testFirstRunOnlyRemembersTheTime(): void
    {
        $this->runCron('', [], 0);
    }

    public function testPostsThatWentLiveRefreshTheCache(): void
    {
        $posts = [$this->createStub(Post::class), $this->createStub(Post::class)];
        $this->runCron('2026-12-25 11:55:00', $posts, 2);
    }

    public function testNothingNewLeavesTheCacheAlone(): void
    {
        $this->runCron('2026-12-25 11:55:00', [], 0);
    }

    /**
     * @param string $lastRun
     * @param Post[] $posts
     * @param int $refreshes
     * @return void
     */
    private function runCron(string $lastRun, array $posts, int $refreshes): void
    {
        $collection = $this->createStub(Collection::class);
        $collection->method('addActiveFilter')->willReturnSelf();
        $collection->method('addFieldToFilter')->willReturnSelf();
        $collection->method('getIterator')->willReturn(new \ArrayIterator($posts));
        $factory = $this->createStub(CollectionFactory::class);
        $factory->method('create')->willReturn($collection);

        $dateTime = $this->createStub(DateTime::class);
        $dateTime->method('gmtDate')->willReturn(self::NOW);

        $flags = $this->createMock(FlagManager::class);
        $flags->method('getFlagData')->willReturn($lastRun !== '' ? $lastRun : null);
        $flags->expects(self::once())->method('saveFlag')->with(PublishScheduledPosts::FLAG_LAST_RUN, self::NOW);

        $events = $this->createMock(ManagerInterface::class);
        $events->expects(self::exactly($refreshes))->method('dispatch')->with('clean_cache_by_tags');

        (new PublishScheduledPosts($factory, $flags, $dateTime, $events))->execute();
    }
}
