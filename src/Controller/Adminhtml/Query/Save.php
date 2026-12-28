<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Controller\Adminhtml\Query;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\CatalogSearchRedirect\Model\Query as QueryModel;
use Infrangible\CatalogSearchRedirect\Model\TermValidator;
use Infrangible\CatalogSearchRedirect\Traits\Query;
use Infrangible\Core\Helper\Instances;
use Infrangible\Core\Helper\Registry;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Magento\PageCache\Model\Cache\Type;
use Magento\PageCache\Model\Config;
use Psr\Log\LoggerInterface;

/**
 * Saves a term.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use Query;

    /**
     * @param Registry $registryHelper
     * @param Instances $instanceHelper
     * @param Context $context
     * @param LoggerInterface $logging
     * @param Session $session
     * @param Config $config
     * @param TypeListInterface $typeList
     * @param TermValidator $termValidator
     */
    public function __construct(
        Registry $registryHelper,
        Instances $instanceHelper,
        Context $context,
        LoggerInterface $logging,
        Session $session,
        protected Config $config,
        protected TypeListInterface $typeList,
        protected TermValidator $termValidator
    ) {
        parent::__construct($registryHelper, $instanceHelper, $context, $logging, $session);
    }

    /**
     * Checks the values; an exception is shown as message above the form.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave(AbstractModel $object): void
    {
        if ($object instanceof QueryModel) {
            $this->termValidator->validate($object);
        }
    }

    /**
     * Marks the page cache as outdated: the result pages of popular searches are cached, and would not be redirected.
     *
     * @param AbstractModel $object
     *
     * @return void
     */
    protected function afterSave(AbstractModel $object): void
    {
        parent::afterSave($object);

        if ($this->config->isEnabled()) {
            $this->typeList->invalidate(Type::TYPE_IDENTIFIER);
        }
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return (string)__('The term has been created.');
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return (string)__('The term has been saved.');
    }
}
