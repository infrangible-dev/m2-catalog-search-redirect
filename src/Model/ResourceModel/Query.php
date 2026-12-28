<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model\ResourceModel;

use Magento\Framework\Model\AbstractModel;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Model\ResourceModel\Db\Context;
use Magento\Framework\Stdlib\DateTime\DateTime;

/**
 * Resource model of the search terms.
 */
class Query extends AbstractDb
{
    /**
     * @param Context $context
     * @param DateTime $dateTime
     * @param string|null $connectionName
     */
    public function __construct(Context $context, protected DateTime $dateTime, ?string $connectionName = null)
    {
        parent::__construct($context, $connectionName);
    }

    /**
     * Sets the table.
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('catalogsearch_query', 'query_id');
    }

    /**
     * Sets the dates of the term.
     *
     * @param AbstractModel $object
     *
     * @return AbstractDb
     */
    protected function _beforeSave(AbstractModel $object): AbstractDb
    {
        $now = $this->dateTime->gmtDate();

        if ($object->isObjectNew()) {
            $object->setData('created_at', $now);
        }

        $object->setData('updated_at', $now);

        return parent::_beforeSave($object);
    }
}
