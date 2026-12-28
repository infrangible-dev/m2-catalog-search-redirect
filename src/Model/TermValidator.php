<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Checks a term before it is saved.
 */
class TermValidator
{
    /** Length of the term and the address in the table. */
    public const TEXT_LENGTH = 255;

    /**
     * @param StoreManagerInterface $storeManager
     * @param Mode $modeSource
     * @param Variables $variables
     */
    public function __construct(
        protected StoreManagerInterface $storeManager,
        protected Mode $modeSource,
        protected Variables $variables
    ) {
    }

    /**
     * Checks the values of the term and removes unnecessary spaces.
     *
     * @param Query $query
     *
     * @return void
     * @throws LocalizedException if a value is not valid
     */
    public function validate(Query $query): void
    {
        $storeId = $this->getNumber($query, 'store_id');

        if ($storeId === null || $storeId === 0 || ! array_key_exists($storeId, $this->storeManager->getStores())) {
            throw new LocalizedException(__('Please select a store view.'));
        }

        if (! array_key_exists($this->getText($query, 'mode'), $this->modeSource->toOptions())) {
            throw new LocalizedException(__('Please select a mode.'));
        }

        $position = $this->getNumber($query, 'position');

        if ($position === null) {
            throw new LocalizedException(__('Please enter a position from 0.'));
        }

        $redirectUrl = $this->getRequiredText($query, 'redirect_url', __('Redirect Url'));

        // other schemes, for example "mailto:", are no pages
        if (preg_match('#^(?!https?://)[a-z][a-z0-9+.-]*:#i', $redirectUrl) === 1) {
            throw new LocalizedException(
                __('Please enter an address with http:// or https://, or a path in the shop.')
            );
        }

        $query->addData([
            'text'         => $this->getRequiredText($query, 'text', __('Term')),
            'store_id'     => $storeId,
            'redirect_url' => $redirectUrl,
            'position'     => $position
        ]);
    }

    /**
     * Returns the text of a required field.
     *
     * @param Query $query
     * @param string $field
     * @param Phrase $label
     *
     * @return string
     * @throws LocalizedException
     */
    private function getRequiredText(Query $query, string $field, Phrase $label): string
    {
        $text = $this->getText($query, $field);

        if ($text === '' || mb_strlen($text) > self::TEXT_LENGTH) {
            throw new LocalizedException(
                __('Please enter 1 to %1 characters in the field "%2".', self::TEXT_LENGTH, $label)
            );
        }

        return $text;
    }

    /**
     * Returns the whole number in a field, null if there is none.
     *
     * @param Query $query
     * @param string $field
     *
     * @return int|null
     */
    private function getNumber(Query $query, string $field): ?int
    {
        $text = $this->getText($query, $field);

        return preg_match('/^\d{1,9}$/D', $text) === 1 ? $this->variables->intValue($text) : null;
    }

    /**
     * Returns the text of a field with single spaces between the words.
     *
     * @param Query $query
     * @param string $field
     *
     * @return string
     */
    private function getText(Query $query, string $field): string
    {
        $text = $this->variables->stringValueOrDefault($query->getData($field));

        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }
}
