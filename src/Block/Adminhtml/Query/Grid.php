<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Block\Adminhtml\Query;

use Exception;
use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;
use Magento\Framework\Data\Collection;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\FileSystemException;

/**
 * Grid of the terms.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * Sorts the terms by their positions.
     *
     * @return void
     * @throws FileSystemException
     */
    public function _construct(): void
    {
        parent::_construct();

        $this->setDefaultSort('position');
        $this->setDefaultDir(Collection::SORT_ORDER_ASC);
    }

    /**
     * The collection needs no changes.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the parent class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addTextColumn('text', (string)__('Term'));
        $this->addStoreStructureColumn('store_id');
        $this->addOptionsClassColumn('mode', (string)__('Mode'), Mode::class);
        $this->addYesNoColumn('case_sensitive', (string)__('Case Sensitive'));
        $this->addTextColumn('redirect_url', (string)__('Redirect Url'));
        $this->addNumberColumn('position', (string)__('Position'));
        $this->addYesNoColumn('status', (string)__('Active'));
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
