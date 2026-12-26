<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model\Form;

use Magento\Backend\Model\UrlInterface as BackendUrlInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Block\PostList;

/**
 * Image uploader fields of the admin forms: the media gallery button and the stored value.
 */
class ImageField
{
    /**
     * @param StoreManagerInterface $storeManager
     * @param BackendUrlInterface $backendUrl
     * @param Filesystem $filesystem
     */
    public function __construct(
        private readonly StoreManagerInterface $storeManager,
        private readonly BackendUrlInterface $backendUrl,
        private readonly Filesystem $filesystem
    ) {
    }

    /**
     * Let image fields open the media gallery.
     *
     * @param array $meta
     * @param array<string,string[]> $fieldsByFieldset
     * @return array
     */
    public function addGallery(array $meta, array $fieldsByFieldset): array
    {
        $gallery = [
            'mediaGallery' => [
                'openDialogUrl' => $this->backendUrl->getUrl('cms/wysiwyg_images/index'),
                'openDialogTitle' => (string)__('Choose Image'),
                'storeId' => (int)$this->storeManager->getStore()->getId(),
            ],
        ];
        foreach ($fieldsByFieldset as $fieldset => $fields) {
            foreach ($fields as $field) {
                if (isset($meta[$fieldset]['children'][$field])) {
                    $config = $meta[$fieldset]['children'][$field]['arguments']['data']['config'] ?? [];
                    $meta[$fieldset]['children'][$field]['arguments']['data']['config'] = $gallery + $config;
                }
            }
        }
        return $meta;
    }

    /**
     * Uploader value of a stored image, with its size and MIME type, so the uploader shows
     * "1080x460, 120 KB" instead of "NaN undefined" for images saved earlier.
     *
     * @param string $image stored value: a file name in slova/blog, or a path in pub/media
     * @return array<int,array<string,mixed>>
     */
    public function getValue(string $image): array
    {
        if ($image === '') {
            return [];
        }
        $path = PostList::resolveImagePath($image);
        $value = [
            'name' => $image,
            'url' => $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . $path,
        ];
        $media = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
        if ($media->isFile($path)) {
            $absolute = $media->getAbsolutePath($path);
            $value += array_filter([
                'size' => (int)($media->stat($path)['size'] ?? 0),
                'type' => function_exists('mime_content_type') ? (string)mime_content_type($absolute) : '',
            ]);
        }
        return [$value];
    }
}
