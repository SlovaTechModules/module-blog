<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\DB\Select;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;
use Magento\Framework\Phrase;
use Magento\Store\Model\Store;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * What posts, categories and authors have in common: their store views, a URL key that is
 * unique within a store view, and their URL rewrites.
 */
abstract class AbstractStoreEntity extends AbstractDb
{
    /** Set before a save: the entity was public, so its old URLs must redirect to the new ones. */
    private const WAS_LIVE = 'was_live';

    /**
     * @param Context $context
     * @param UrlRewriteGenerator $urlRewriteGenerator
     * @param StoreLink $storeLink
     * @param string|null $connectionName
     */
    public function __construct(
        Context $context,
        protected readonly UrlRewriteGenerator $urlRewriteGenerator,
        private readonly StoreLink $storeLink,
        ?string $connectionName = null
    ) {
        parent::__construct($context, $connectionName);
    }

    /**
     * Link table entity → store view.
     *
     * @return string
     */
    abstract protected function getStoreTable(): string;

    /**
     * Error shown when the URL key is taken.
     *
     * @return Phrase
     */
    abstract protected function getUrlKeyTakenMessage(): Phrase;

    /**
     * Write the entity's URL rewrites.
     *
     * @param int $id
     * @param string $urlKey
     * @param int[] $storeIds
     * @param bool $leaveRedirects
     * @return void
     */
    abstract protected function generateUrls(int $id, string $urlKey, array $storeIds, bool $leaveRedirects): void;

    /**
     * Delete the entity's URL rewrites.
     *
     * @param int $id
     * @return void
     */
    abstract protected function deleteUrls(int $id): void;

    /**
     * Store ids of an entity; [0] = all store views.
     *
     * @param int $id
     * @return int[]
     */
    public function getStoreIds(int $id): array
    {
        return $this->storeLink->getStoreIds($this->getStoreTable(), $this->getIdFieldName(), $id);
    }

    /**
     * Keep only the entities shown in a store view.
     *
     * @param Select $select
     * @param int $storeId
     * @param string $column the entity id in $select
     * @return void
     */
    public function addStoreFilter(Select $select, int $storeId, string $column): void
    {
        $this->storeLink->addFilter($select, $this->getStoreTable(), $this->getIdFieldName(), $storeId, $column);
    }

    /**
     * Whether a stored row is public.
     *
     * @param array $row
     * @return bool
     */
    protected function isLive(array $row): bool
    {
        return (int)$row['is_active'] === 1;
    }

    /**
     * Check the URL key; remember whether the entity was public until now.
     *
     * @param AbstractModel $object
     * @return $this
     * @throws AlreadyExistsException
     */
    protected function _beforeSave(AbstractModel $object)
    {
        $id = (int)$object->getId();
        $object->setData('store_ids', $this->getStoreIdsToSave($object));

        $urlKey = (string)$object->getData('url_key');
        if ($urlKey !== '' && $this->storeLink->isUrlKeyTaken(
            $this->getMainTable(),
            $this->getStoreTable(),
            $this->getIdFieldName(),
            $urlKey,
            $object->getData('store_ids'),
            $id
        )) {
            throw new AlreadyExistsException($this->getUrlKeyTakenMessage());
        }

        $row = $id ? $this->getConnection()->fetchRow(
            $this->getConnection()->select()
                ->from($this->getMainTable())
                ->where($this->getIdFieldName() . ' = ?', $id)
        ) : false;
        $object->setData(self::WAS_LIVE, $row && $this->isLive($row));

        return parent::_beforeSave($object);
    }

    /**
     * Save the store views and the URLs.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _afterSave(AbstractModel $object)
    {
        $result = parent::_afterSave($object);
        $id = (int)$object->getId();
        $storeIds = (array)$object->getData('store_ids');

        $this->storeLink->save($this->getStoreTable(), $this->getIdFieldName(), $id, $storeIds);

        $urlKey = (string)$object->getData('url_key');
        if ($urlKey !== '') {
            $this->generateUrls($id, $urlKey, $storeIds, (bool)$object->getData(self::WAS_LIVE));
        }
        return $result;
    }

    /**
     * Delete the URLs.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _afterDelete(AbstractModel $object)
    {
        $this->deleteUrls((int)$object->getId());
        return parent::_afterDelete($object);
    }

    /**
     * Store ids given with the save, else the ones it has, else all store views (an entity
     * created from code that knows nothing about store views).
     *
     * @param AbstractModel $object
     * @return int[]
     */
    private function getStoreIdsToSave(AbstractModel $object): array
    {
        $storeIds = StoreLink::normalize($object->getData('store_ids'));
        if (!$storeIds && $object->getId()) {
            $storeIds = $this->getStoreIds((int)$object->getId());
        }
        return $storeIds ?: [Store::DEFAULT_STORE_ID];
    }
}
