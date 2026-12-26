<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Block;

use DOMDocument;
use DOMElement;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;
use Magento\Store\Model\StoreManagerInterface;
use Slova\Blog\Api\Data\PostInterface;
use Slova\Blog\Model\AuthorProvider;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\DateFormatter;
use Slova\Blog\Model\Post;
use Slova\Blog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Slova\Blog\Model\ResourceModel\Post\Collection;
use Slova\Blog\Model\ResourceModel\Post\CollectionFactory;
use Slova\Blog\Model\Url as BlogUrl;

/**
 * The newest posts as an RSS 2.0 feed: title, link, date, author, categories, short
 * description and picture of each.
 */
class Rss extends AbstractBlock implements IdentityInterface
{
    private const POSTS = 20;
    private const NS_XML = 'http://www.w3.org/2000/xmlns/';
    private const NS_ATOM = 'http://www.w3.org/2005/Atom';
    private const NS_DC = 'http://purl.org/dc/elements/1.1/';
    private const NS_MEDIA = 'http://search.yahoo.com/mrss/';

    /** @var Collection|null */
    private ?Collection $posts = null;

    /**
     * @param Context $context
     * @param CollectionFactory $collectionFactory
     * @param CategoryCollectionFactory $categoryCollectionFactory
     * @param StoreManagerInterface $storeManager
     * @param AuthorProvider $authorProvider
     * @param BlogUrl $blogUrl
     * @param Config $config
     * @param DateFormatter $dateFormatter
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly CollectionFactory $collectionFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly AuthorProvider $authorProvider,
        private readonly BlogUrl $blogUrl,
        private readonly Config $config,
        private readonly DateFormatter $dateFormatter,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Any post may enter or leave the feed.
     *
     * @return string[]
     */
    public function getIdentities(): array
    {
        return [PostInterface::CACHE_TAG];
    }

    /**
     * @inheritDoc
     */
    protected function _toHtml()
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;

        $rss = $document->createElement('rss');
        $rss->setAttribute('version', '2.0');
        $rss->setAttributeNS(self::NS_XML, 'xmlns:atom', self::NS_ATOM);
        $rss->setAttributeNS(self::NS_XML, 'xmlns:dc', self::NS_DC);
        $rss->setAttributeNS(self::NS_XML, 'xmlns:media', self::NS_MEDIA);
        $document->appendChild($rss);

        $channel = $document->createElement('channel');
        $rss->appendChild($channel);
        $title = $this->config->getTitle();
        $store = (string)$this->storeManager->getStore()->getFrontendName();
        $this->addText($channel, 'title', $store !== '' ? $title . ' | ' . $store : $title);
        $this->addText($channel, 'link', $this->blogUrl->getBaseUrl());
        $this->addText($channel, 'description', $this->config->getMetaDescription() ?: $title);
        $this->addText($channel, 'language', $this->dateFormatter->getLanguageTag());

        $self = $document->createElementNS(self::NS_ATOM, 'atom:link');
        $self->setAttribute('href', $this->blogUrl->getRssUrl());
        $self->setAttribute('rel', 'self');
        $self->setAttribute('type', 'application/rss+xml');
        $channel->appendChild($self);

        $categories = $this->getCategoryNames();
        foreach ($this->getPosts() as $post) {
            $this->addPost($channel, $post, $categories);
        }

        return (string)$document->saveXML();
    }

    /**
     * Add one post.
     *
     * @param DOMElement $channel
     * @param Post $post
     * @param array<int,string> $categories names by id
     * @return void
     */
    private function addPost(DOMElement $channel, Post $post, array $categories): void
    {
        $document = $channel->ownerDocument;
        $url = $this->blogUrl->getPostUrl((string)$post->getUrlKey());
        $date = strtotime((string)($post->getPublishedAt() ?: $post->getCreatedAt()) . ' UTC');

        $item = $document->createElement('item');
        $channel->appendChild($item);
        $this->addText($item, 'title', (string)$post->getTitle());
        $this->addText($item, 'link', $url);
        $this->addText($item, 'guid', $url);
        if ($date !== false) {
            $this->addText($item, 'pubDate', gmdate(DATE_RSS, $date));
        }
        $author = $this->authorProvider->getForPost($post);
        if ($author) {
            $this->addText($item, 'dc:creator', (string)$author->getName(), self::NS_DC);
        }
        foreach ($post->getCategoryIds() as $categoryId) {
            if (isset($categories[(int)$categoryId])) {
                $this->addText($item, 'category', $categories[(int)$categoryId]);
            }
        }
        $this->addText($item, 'description', trim((string)$post->getShortContent()));

        $image = PostList::resolveImagePath((string)$post->getFeaturedImage());
        if ($image !== '') {
            $media = $document->createElementNS(self::NS_MEDIA, 'media:content');
            $media->setAttribute(
                'url',
                $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . $image
            );
            $media->setAttribute('medium', 'image');
            $item->appendChild($media);
        }
    }

    /**
     * Add an element with text, without the control characters XML does not allow.
     *
     * @param DOMElement $parent
     * @param string $name
     * @param string $text
     * @param string|null $namespace
     * @return void
     */
    private function addText(DOMElement $parent, string $name, string $text, ?string $namespace = null): void
    {
        $document = $parent->ownerDocument;
        $text = (string)preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $text);
        $element = $namespace !== null
            ? $document->createElementNS($namespace, $name)
            : $document->createElement($name);
        $element->appendChild($document->createTextNode($text));
        $parent->appendChild($element);
    }

    /**
     * The newest published posts of this store view.
     *
     * @return Collection
     */
    private function getPosts(): Collection
    {
        if ($this->posts === null) {
            $this->posts = $this->collectionFactory->create()
                ->addActiveFilter()
                ->addPublishedFilter()
                ->addStoreFilter((int)$this->storeManager->getStore()->getId())
                ->applyDefaultOrder()
                ->setPageSize(self::POSTS)
                ->setCurPage(1);
        }
        return $this->posts;
    }

    /**
     * Active categories of this store view.
     *
     * @return array<int,string> names by id
     */
    private function getCategoryNames(): array
    {
        $names = [];
        $collection = $this->categoryCollectionFactory->create()
            ->addActiveFilter()
            ->addStoreFilter((int)$this->storeManager->getStore()->getId());
        foreach ($collection as $category) {
            $names[(int)$category->getId()] = (string)$category->getName();
        }
        return $names;
    }
}
