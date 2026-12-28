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
 * Deletes several terms.
 */
class MassDelete extends \Infrangible\BackendWidget\Controller\Backend\Object\MassDelete
{
    use Query;

    /**
     * Returns the message after deleting.
     *
     * @return string
     */
    protected function getObjectsDeletedMessage(): string
    {
        return (string)__('%d terms have been deleted.');
    }
}
