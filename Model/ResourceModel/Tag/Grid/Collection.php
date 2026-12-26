<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\ResourceModel\Tag\Grid;

use Magento\Framework\View\Element\UiComponent\DataProvider\SearchResult;

/**
 * Tags grid in the admin, with the number of posts of each tag.
 */
class Collection extends SearchResult
{
    /**
     * @inheritDoc
     */
    protected function _initSelect()
    {
        parent::_initSelect();
        $posts = $this->getConnection()->select()
            ->from(['link' => $this->getTable('slova_blog_post_tag')], ['COUNT(*)'])
            ->where('link.tag_id = main_table.tag_id');
        $this->getSelect()->columns(['posts_count' => new \Zend_Db_Expr('(' . $posts->assemble() . ')')]);
        return $this;
    }
}
