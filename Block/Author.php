<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Slova\Blog\Api\Data\AuthorInterface;
use Slova\Blog\Model\Author as AuthorModel;
use Slova\Blog\Model\AuthorProvider;
use Slova\Blog\Model\AuthorSchema;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\Post;
use Slova\Blog\Model\SideTextFormatter;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * An author's photo, role and bio: on top of the author page, and in the box under a post.
 * Also renders their styles and the author page's structured data. Nothing is rendered when
 * there is no author.
 */
class Author extends Template implements IdentityInterface
{
    /**
     * @param Template\Context $context
     * @param Registry $registry
     * @param AuthorProvider $authorProvider
     * @param AuthorSchema $authorSchema
     * @param BlogUrl $blogUrl
     * @param Config $config
     * @param SideTextFormatter $textFormatter
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        private readonly Registry $registry,
        private readonly AuthorProvider $authorProvider,
        private readonly AuthorSchema $authorSchema,
        private readonly BlogUrl $blogUrl,
        private readonly Config $config,
        private readonly SideTextFormatter $textFormatter,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Author of the page, or of the current post.
     *
     * @return AuthorModel|null
     */
    public function getAuthor(): ?AuthorModel
    {
        $author = $this->registry->registry('current_blog_author');
        if ($author instanceof AuthorModel) {
            return $author;
        }
        $post = $this->registry->registry('current_blog_post');
        return $post instanceof Post ? $this->authorProvider->getForPost($post) : null;
    }

    /**
     * Whether this is the author's own page (not the box under a post).
     *
     * @return bool
     */
    public function isAuthorPage(): bool
    {
        return $this->registry->registry('current_blog_author') instanceof AuthorModel;
    }

    /**
     * Whether the page has something to show besides the name, which is its heading.
     *
     * @return bool
     */
    public function hasDetails(): bool
    {
        $author = $this->getAuthor();
        return $author && ($this->getPhotoPath() !== ''
            || trim((string)$author->getJobTitle()) !== ''
            || trim((string)$author->getBio()) !== '');
    }

    /**
     * Whether the box under posts is switched on (setting).
     *
     * @return bool
     */
    public function isBoxEnabled(): bool
    {
        return $this->config->isAuthorBoxEnabled();
    }

    /**
     * Media path of the photo.
     *
     * @return string
     */
    public function getPhotoPath(): string
    {
        return PostList::resolveImagePath((string)$this->getAuthor()?->getPhoto());
    }

    /**
     * Bio as safe HTML (only <strong> and <em> kept).
     *
     * @return string
     */
    public function getBioHtml(): string
    {
        return $this->textFormatter->format((string)$this->getAuthor()?->getBio());
    }

    /**
     * Public URL of the author page.
     *
     * @return string
     */
    public function getAuthorUrl(): string
    {
        return $this->blogUrl->getAuthorUrl((string)$this->getAuthor()?->getUrlKey());
    }

    /**
     * Structured data of the author page (schema.org ProfilePage), or ''.
     *
     * @return string
     */
    public function getProfileJsonLd(): string
    {
        $author = $this->getAuthor();
        if (!$author || !$this->isAuthorPage()) {
            return '';
        }
        $person = $this->authorSchema->getPerson($author);
        $bio = trim(strip_tags((string)$author->getBio()));
        if ($bio !== '') {
            $person['description'] = $bio;
        }
        $json = json_encode(
            [
                '@context' => 'https://schema.org',
                '@type' => 'ProfilePage',
                'url' => $this->getAuthorUrl(),
                'mainEntity' => $person,
            ],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
        );
        return $json !== false ? $json : '';
    }

    /**
     * @inheritDoc
     */
    public function getIdentities(): array
    {
        $author = $this->getAuthor();
        return $author ? [AuthorInterface::CACHE_TAG . '_' . $author->getId()] : [];
    }

    /**
     * @inheritDoc
     */
    protected function _toHtml()
    {
        return $this->getAuthor() ? parent::_toHtml() : '';
    }
}
