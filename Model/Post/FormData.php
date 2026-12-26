<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Post;

use Slova\Blog\Model\ImageUploader;
use Slova\Blog\Model\RelatedSkuResolver;
use Slova\Blog\Model\TagNames;
use Slova\Blog\Model\UrlKeyGenerator;

/**
 * Turns the values of the admin post form into post data: uploaded images moved out of
 * tmp, URL key, publish date, categories, tags, related products. Used by Save, Save Draft
 * and Preview, so a preview shows exactly what a save would store.
 */
class FormData
{
    public const IMAGE_FIELDS = ['featured_image', 'thumbnail_mobile', 'side_image', 'og_image'];

    /**
     * @param ImageUploader $imageUploader
     * @param UrlKeyGenerator $urlKeyGenerator
     * @param RelatedSkuResolver $relatedSkuResolver
     * @param TagNames $tagNames
     */
    public function __construct(
        private readonly ImageUploader $imageUploader,
        private readonly UrlKeyGenerator $urlKeyGenerator,
        private readonly RelatedSkuResolver $relatedSkuResolver,
        private readonly TagNames $tagNames
    ) {
    }

    /**
     * Normalize form values.
     *
     * @param array $data
     * @return array{data:array,missing_skus:string[]}
     */
    public function normalize(array $data): array
    {
        foreach (self::IMAGE_FIELDS as $field) {
            $data[$field] = $this->imageUploader->fromFormValue($data[$field] ?? null);
        }

        $source = !empty($data['url_key']) ? (string)$data['url_key'] : (string)($data['title'] ?? '');
        $data['url_key'] = $this->urlKeyGenerator->generate($source);

        if (empty($data['published_at'])) {
            $data['published_at'] = null;
        }
        $data['author_id'] = (int)($data['author_id'] ?? 0) ?: null;

        $categoryIds = $data['category_ids'] ?? [];
        if (is_string($categoryIds)) {
            $categoryIds = explode(',', $categoryIds);
        }
        $data['category_ids'] = array_values(array_filter(array_map('intval', (array)$categoryIds)));

        $data['tag_names'] = $this->tagNames->split((string)($data['tags'] ?? ''));
        unset($data['tags']);

        $related = $this->relatedSkuResolver->resolve((string)($data['related_skus'] ?? ''));
        unset($data['related_skus']);
        $data['product_ids'] = $related['ids'];

        if (empty($data['post_id'])) {
            unset($data['post_id']);
        }

        return ['data' => $data, 'missing_skus' => $related['missing']];
    }
}
