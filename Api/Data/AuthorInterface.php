<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Api\Data;

/**
 * Fields of a blog author.
 */
interface AuthorInterface
{
    public const AUTHOR_ID = 'author_id';
    public const NAME = 'name';
    public const URL_KEY = 'url_key';
    public const IS_ACTIVE = 'is_active';
    public const JOB_TITLE = 'job_title';
    public const PHOTO = 'photo';
    public const BIO = 'bio';
    public const LINKS = 'links';
    public const META_TITLE = 'meta_title';
    public const META_DESCRIPTION = 'meta_description';

    public const CACHE_TAG = 'slova_blog_author';
    public const ENTITY_TYPE = 'slova_blog_author';
}
