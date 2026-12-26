<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Cron;

use Magento\Framework\Event\ManagerInterface;
use Magento\Framework\FlagManager;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory;

/**
 * Shows scheduled posts on time: when a publish date is reached, the cached pages that list
 * posts are refreshed. Without it, a full page cache would keep the old list until it expires.
 */
class PublishScheduledPosts
{
    public const FLAG_LAST_RUN = 'slova_blog_scheduled_last_run';

    /**
     * @param CollectionFactory $collectionFactory
     * @param FlagManager $flagManager
     * @param DateTime $dateTime
     * @param ManagerInterface $eventManager
     */
    public function __construct(
        private readonly CollectionFactory $collectionFactory,
        private readonly FlagManager $flagManager,
        private readonly DateTime $dateTime,
        private readonly ManagerInterface $eventManager
    ) {
    }

    /**
     * Refresh the cached blog pages when posts went live since the last run.
     *
     * @return void
     */
    public function execute(): void
    {
        $now = (string)$this->dateTime->gmtDate();
        $lastRun = (string)$this->flagManager->getFlagData(self::FLAG_LAST_RUN);

        // First run: nothing to compare with, start counting from now.
        if ($lastRun !== '' && $lastRun < $now) {
            $posts = $this->collectionFactory->create()
                ->addActiveFilter()
                ->addFieldToFilter('published_at', ['gt' => $lastRun])
                ->addFieldToFilter('published_at', ['lteq' => $now]);
            foreach ($posts as $post) {
                $this->eventManager->dispatch('clean_cache_by_tags', ['object' => $post]);
            }
        }

        $this->flagManager->saveFlag(self::FLAG_LAST_RUN, $now);
    }
}
