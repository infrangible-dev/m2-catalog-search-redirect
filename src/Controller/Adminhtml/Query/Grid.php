<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Controller\Adminhtml\Query;

use Infrangible\CatalogSearchRedirect\Traits\Query;

/**
 * Reloads the grid of the terms.
 */
class Grid extends \Infrangible\BackendWidget\Controller\Backend\Object\Grid
{
    use Query;
}
