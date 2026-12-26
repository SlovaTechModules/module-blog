<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Api\Data;

/**
 * Fields of a blog tag.
 */
interface TagInterface
{
    public const TAG_ID = 'tag_id';
    public const NAME = 'name';
    public const URL_KEY = 'url_key';
    public const META_TITLE = 'meta_title';
    public const META_DESCRIPTION = 'meta_description';

    public const CACHE_TAG = 'slova_blog_tag';
    public const ENTITY_TYPE = 'slova_blog_tag';

    /** A tag page with fewer posts says too little to be worth a place in search results. */
    public const MIN_POSTS_TO_INDEX = 3;
}
