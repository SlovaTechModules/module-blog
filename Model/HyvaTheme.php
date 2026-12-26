<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Model;

use Magento\Framework\View\DesignInterface;

/**
 * Whether the store view's theme is a Hyvä theme: Hyva/* itself or a theme inheriting from one.
 * Anything else is treated as Luma. No dependency on Hyvä's code.
 */
class HyvaTheme
{
    /**
     * @param DesignInterface $design
     */
    public function __construct(
        private readonly DesignInterface $design
    ) {
    }

    /**
     * Whether the current design theme is, or inherits from, a Hyvä theme.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        $theme = $this->design->getDesignTheme();
        for ($depth = 0; $theme && $depth < 10; $depth++) {
            if (str_starts_with((string)$theme->getCode(), 'Hyva/')) {
                return true;
            }
            $theme = $theme->getParentTheme();
        }
        return false;
    }
}
