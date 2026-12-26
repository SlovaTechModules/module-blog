<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel;

use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;
use Slova\Blog\Model\TagNames;
use Slova\Blog\Model\UrlKeyGenerator;
use Slova\Blog\Model\UrlRewriteGenerator;

/**
 * Blog tags in the database.
 */
class Tag extends AbstractDb
{
    /**
     * @param Context $context
     * @param UrlRewriteGenerator $urlRewriteGenerator
     * @param UrlKeyGenerator $urlKeyGenerator
     * @param TagNames $tagNames
     * @param string|null $connectionName
     */
    public function __construct(
        Context $context,
        private readonly UrlRewriteGenerator $urlRewriteGenerator,
        private readonly UrlKeyGenerator $urlKeyGenerator,
        private readonly TagNames $tagNames,
        ?string $connectionName = null
    ) {
        parent::__construct($context, $connectionName);
    }

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init('slova_blog_tag', 'tag_id');
    }

    /**
     * Ids of all tags by the comparable form of their names.
     *
     * @return array<string,int>
     */
    public function getIdsByComparableName(): array
    {
        $connection = $this->getConnection();
        $names = $connection->fetchPairs(
            $connection->select()->from($this->getMainTable(), ['tag_id', 'name'])->order('tag_id ASC')
        );
        $ids = [];
        foreach ($names as $id => $name) {
            $ids[$this->tagNames->getComparable((string)$name)] ??= (int)$id;
        }
        return $ids;
    }

    /**
     * Names of all tags, the most used first, for the suggestions in the post form.
     *
     * @return string[]
     */
    public function getNames(): array
    {
        $connection = $this->getConnection();
        return $connection->fetchCol(
            $connection->select()
                ->from(['tag' => $this->getMainTable()], ['name'])
                ->joinLeft(
                    ['link' => $this->getTable('slova_blog_post_tag')],
                    'link.tag_id = tag.tag_id',
                    []
                )
                ->group('tag.tag_id')
                ->order(['COUNT(link.post_id) DESC', 'tag.name ASC'])
        );
    }

    /**
     * Check the name; fill in or check the URL key.
     *
     * @param AbstractModel $object
     * @return $this
     * @throws LocalizedException
     */
    protected function _beforeSave(AbstractModel $object)
    {
        $id = (int)$object->getId();
        $name = (string)$object->getData('name');
        if (str_contains($name, ',')) {
            throw new LocalizedException(__('A tag cannot contain a comma: commas separate the tags of a post.'));
        }
        $name = $this->tagNames->clean([$name])[0] ?? '';
        if ($name === '') {
            throw new LocalizedException(__('Please enter the name of the tag.'));
        }
        $sameName = $this->getIdsByComparableName()[$this->tagNames->getComparable($name)] ?? $id;
        if ($sameName !== $id) {
            throw new AlreadyExistsException(__('The tag "%1" already exists.', $name));
        }
        $object->setData('name', $name);

        $urlKey = $this->urlKeyGenerator->generate((string)$object->getData('url_key'));
        if ($urlKey === '') {
            $urlKey = $this->createUrlKey($name, $id);
        } elseif ($this->isUrlKeyTaken($urlKey, $id)) {
            throw new AlreadyExistsException(__('A tag with this URL key already exists.'));
        }
        $object->setData('url_key', $urlKey);

        return parent::_beforeSave($object);
    }

    /**
     * Save the URLs; the old ones redirect.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _afterSave(AbstractModel $object)
    {
        $this->urlRewriteGenerator->writeForTag((int)$object->getId(), (string)$object->getData('url_key'));
        return parent::_afterSave($object);
    }

    /**
     * Delete the URLs.
     *
     * @param AbstractModel $object
     * @return $this
     */
    protected function _afterDelete(AbstractModel $object)
    {
        $this->urlRewriteGenerator->deleteForTag((int)$object->getId());
        return parent::_afterDelete($object);
    }

    /**
     * A free URL key for a name: "C++" gets c-2 when "C" has c.
     *
     * @param string $name
     * @param int $ownId
     * @return string
     */
    private function createUrlKey(string $name, int $ownId): string
    {
        $base = $this->urlKeyGenerator->generate($name) ?: 'tag';
        $urlKey = $base;
        for ($i = 2; $this->isUrlKeyTaken($urlKey, $ownId); $i++) {
            $urlKey = $base . '-' . $i;
        }
        return $urlKey;
    }

    /**
     * Whether another tag has this URL key.
     *
     * @param string $urlKey
     * @param int $ownId
     * @return bool
     */
    private function isUrlKeyTaken(string $urlKey, int $ownId): bool
    {
        $connection = $this->getConnection();
        return (bool)$connection->fetchOne(
            $connection->select()
                ->from($this->getMainTable(), ['tag_id'])
                ->where('url_key = ?', $urlKey)
                ->where('tag_id != ?', $ownId)
        );
    }
}
