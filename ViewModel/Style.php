<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Slova\Blog\Model\Config;
use Slova\Blog\Model\HyvaTheme;

/**
 * What the styles need: the settings, and the differences between Hyvä and Luma.
 *
 * The styles are written for Hyvä (1rem = 16px, theme colors as CSS variables). Luma sets the
 * root font size to 62.5% and has no color variables, so there the rem values become pixels
 * and the default colors are Luma's own.
 */
class Style implements ArgumentInterface
{
    private const REM_PX = 16;

    /**
     * @param Config $config
     * @param HyvaTheme $hyvaTheme
     */
    public function __construct(
        private readonly Config $config,
        private readonly HyvaTheme $hyvaTheme
    ) {
    }

    /**
     * Accent color from the settings, or '' to follow the theme.
     *
     * @return string
     */
    public function getAccentColor(): string
    {
        return $this->config->getAccentColor();
    }

    /**
     * Card image fit: "cover" or "contain".
     *
     * @return string
     */
    public function getCardImageFit(): string
    {
        return $this->config->getCardImageFit();
    }

    /**
     * Whether the page is shown in a Hyvä theme.
     *
     * @return bool
     */
    public function isHyva(): bool
    {
        return $this->hyvaTheme->isActive();
    }

    /**
     * Accent color of a theme that defines no --color-primary.
     *
     * @return string
     */
    public function getDefaultAccent(): string
    {
        return $this->isHyva() ? '#1d4ed8' : '#1979c3';
    }

    /**
     * Text color of a theme that defines no --color-fg.
     *
     * @return string
     */
    public function getDefaultText(): string
    {
        return $this->isHyva() ? '#111827' : '#333';
    }

    /**
     * Secondary text color of a theme that defines no --color-fg-secondary.
     *
     * @return string
     */
    public function getDefaultMuted(): string
    {
        return $this->isHyva() ? '#6b7280' : '#666';
    }

    /**
     * The styles as this theme needs them: unchanged on Hyvä, rem values in pixels elsewhere,
     * so the blog has the same size whatever root font size the theme sets.
     *
     * @param string $css
     * @return string
     */
    public function css(string $css): string
    {
        if ($this->isHyva()) {
            return $css;
        }
        return (string)preg_replace_callback(
            '/(?<![\w.#])(\d*\.?\d+)rem\b/',
            static fn (array $match): string => round((float)$match[1] * self::REM_PX, 2) . 'px',
            $css
        );
    }
}
