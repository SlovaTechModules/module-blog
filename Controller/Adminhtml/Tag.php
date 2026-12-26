<?php
/**
 * Slova_Blog
 * Copyright © Slova. Licensed under the MIT License, see LICENSE.
 */

declare(strict_types=1);

namespace Slova\Blog\Controller\Adminhtml;

use Magento\Backend\App\Action;

/**
 * Admin pages of blog tags.
 */
abstract class Tag extends Action
{
    public const ADMIN_RESOURCE = 'Slova_Blog::tag';
}
