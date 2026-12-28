<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Block\Adminhtml\Query;

use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;
use Infrangible\CatalogSearchRedirect\Model\Config\Source\StoreView;

/**
 * Form of a term.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addTextField($fieldSet, 'text', (string)__('Term'), true);
        $this->addOptionsClassField($fieldSet, 'store_id', (string)__('Store View'), StoreView::class, null, true);
        $this->addOptionsClassField($fieldSet, 'mode', (string)__('Mode'), Mode::class, Mode::EQUALS, true);
        $this->addYesNoField($fieldSet, 'case_sensitive', (string)__('Case Sensitive'), true);
        $this->addTextField($fieldSet, 'redirect_url', (string)__('Redirect Url'), true);
        $this->addTextField($fieldSet, 'position', (string)__('Position'), true);
        $this->addYesNoField($fieldSet, 'status', (string)__('Active'), true);

        $form->getElement('text')?->setData('note', __('* stands for any number of letters and digits.'));
        $form->getElement('redirect_url')?->setData(
            'note',
            __('An address with http:// or https://, or a path in the shop, for example "sale.html".')
        );
        $form->getElement('position')?->setData('note', __('The first matching term is used.'));
    }
}
