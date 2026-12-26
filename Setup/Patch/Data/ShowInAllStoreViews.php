<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Posts and categories made before 1.2.0 were shown in every store view: keep it so.
 */
class ShowInAllStoreViews implements DataPatchInterface
{
    private const TABLES = [
        'post_id' => ['slova_blog_post', 'slova_blog_post_store'],
        'category_id' => ['slova_blog_category', 'slova_blog_category_store'],
    ];

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        private readonly ModuleDataSetupInterface $moduleDataSetup
    ) {
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $connection = $this->moduleDataSetup->getConnection();
        foreach (self::TABLES as $field => [$mainTable, $storeTable]) {
            $storeTable = $this->moduleDataSetup->getTable($storeTable);
            $select = $connection->select()
                ->from(['entity' => $this->moduleDataSetup->getTable($mainTable)], [$field])
                ->joinLeft(['link' => $storeTable], 'link.' . $field . ' = entity.' . $field, [])
                ->where('link.store_id IS NULL');
            $rows = array_map(
                static fn ($id): array => [$field => (int)$id, 'store_id' => 0],
                $connection->fetchCol($select)
            );
            if ($rows) {
                $connection->insertMultiple($storeTable, $rows);
            }
        }
        return $this;
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public function getAliases()
    {
        return [];
    }
}
