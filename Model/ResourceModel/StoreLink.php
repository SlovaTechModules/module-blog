<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Store\Model\Store;

/**
 * The store views of posts, categories and authors: one link table for each, where store id 0
 * means all store views (as for CMS pages).
 */
class StoreLink
{
    /**
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        private readonly ResourceConnection $resourceConnection
    ) {
    }

    /**
     * Clean list of store ids: whole numbers, each once; [0] when all store views are included.
     *
     * @param mixed $storeIds array or comma-separated string
     * @return int[]
     */
    public static function normalize(mixed $storeIds): array
    {
        if (is_string($storeIds)) {
            $storeIds = $storeIds === '' ? [] : explode(',', $storeIds);
        }
        $ids = array_values(array_unique(array_map('intval', (array)$storeIds)));
        sort($ids);
        return in_array(Store::DEFAULT_STORE_ID, $ids, true) ? [Store::DEFAULT_STORE_ID] : $ids;
    }

    /**
     * Store ids of one entity.
     *
     * @param string $table link table
     * @param string $field entity id column
     * @param int $id
     * @return int[]
     */
    public function getStoreIds(string $table, string $field, int $id): array
    {
        return $this->getStoreIdsByEntity($table, $field, [$id])[$id] ?? [];
    }

    /**
     * Store ids of several entities, keyed by entity id.
     *
     * @param string $table
     * @param string $field
     * @param int[] $ids
     * @return array<int,int[]>
     */
    public function getStoreIdsByEntity(string $table, string $field, array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $connection = $this->getConnection();
        $rows = $connection->fetchAll(
            $connection->select()
                ->from($this->getTable($table), [$field, 'store_id'])
                ->where($field . ' IN (?)', $ids)
                ->order('store_id ASC')
        );
        $storeIds = [];
        foreach ($rows as $row) {
            $storeIds[(int)$row[$field]][] = (int)$row['store_id'];
        }
        return $storeIds;
    }

    /**
     * Replace the store ids of an entity.
     *
     * @param string $table
     * @param string $field
     * @param int $id
     * @param int[] $storeIds
     * @return void
     */
    public function save(string $table, string $field, int $id, array $storeIds): void
    {
        $connection = $this->getConnection();
        $connection->delete($this->getTable($table), [$field . ' = ?' => $id]);
        $rows = array_map(
            static fn (int $storeId): array => [$field => $id, 'store_id' => $storeId],
            self::normalize($storeIds)
        );
        if ($rows) {
            $connection->insertMultiple($this->getTable($table), $rows);
        }
    }

    /**
     * Keep only the rows shown in a store view.
     *
     * A subquery and not a join, so a row is never listed or counted twice.
     *
     * @param Select $select
     * @param string $table
     * @param string $field
     * @param int $storeId
     * @param string $column the entity id in $select, e.g. "main_table.post_id"
     * @return void
     */
    public function addFilter(Select $select, string $table, string $field, int $storeId, string $column): void
    {
        $visible = $this->getConnection()->select()
            ->from($this->getTable($table), [$field])
            ->where('store_id IN (?)', [Store::DEFAULT_STORE_ID, $storeId]);
        $select->where($column . ' IN (' . $visible->assemble() . ')');
    }

    /**
     * Whether another entity already uses a URL key in one of these store views.
     *
     * The same key may be used twice as long as no store view shows both, e.g. a German and an
     * English post about yoga, each at /blog/yoga of its own store view.
     *
     * @param string $mainTable
     * @param string $table
     * @param string $field
     * @param string $urlKey
     * @param int[] $storeIds
     * @param int $ownId
     * @return bool
     */
    public function isUrlKeyTaken(
        string $mainTable,
        string $table,
        string $field,
        string $urlKey,
        array $storeIds,
        int $ownId
    ): bool {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from(['entity' => $this->getTable($mainTable)], [$field])
            ->join(['link' => $this->getTable($table)], 'link.' . $field . ' = entity.' . $field, [])
            ->where('entity.url_key = ?', $urlKey)
            ->where('entity.' . $field . ' != ?', $ownId)
            ->limit(1);
        if (!in_array(Store::DEFAULT_STORE_ID, $storeIds, true)) {
            $select->where('link.store_id IN (?)', array_merge([Store::DEFAULT_STORE_ID], $storeIds));
        }
        return (bool)$connection->fetchOne($select);
    }

    /**
     * Database connection.
     *
     * @return AdapterInterface
     */
    private function getConnection(): AdapterInterface
    {
        return $this->resourceConnection->getConnection();
    }

    /**
     * Table name with the prefix of this installation.
     *
     * @param string $table
     * @return string
     */
    private function getTable(string $table): string
    {
        return $this->resourceConnection->getTableName($table);
    }
}
