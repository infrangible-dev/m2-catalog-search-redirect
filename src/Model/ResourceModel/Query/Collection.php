<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model\ResourceModel\Query;

use Infrangible\CatalogSearchRedirect\Model\Query;
use Infrangible\CatalogSearchRedirect\Model\ResourceModel\Query as QueryResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection of the search terms.
 */
class Collection extends AbstractCollection
{
    /**
     * Sets the model and the resource model.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Query::class, QueryResource::class);
    }

    /**
     * Only loads the terms of a store view.
     *
     * @param int $storeId
     *
     * @return void
     */
    public function addStoreFilter(int $storeId): void
    {
        $this->addFieldToFilter('store_id', ['eq' => $storeId]);
    }

    /**
     * Only loads active terms.
     *
     * @return void
     */
    public function addActiveFilter(): void
    {
        $this->addFieldToFilter('status', ['eq' => 1]);
    }

    /**
     * Loads the terms in the order of their positions.
     *
     * @param string $direction
     *
     * @return void
     */
    public function orderByPosition(string $direction = self::SORT_ORDER_ASC): void
    {
        $this->addOrder('position', $direction);
    }
}
