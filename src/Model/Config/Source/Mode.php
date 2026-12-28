<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Phrase;

/**
 * The ways in which a term is compared with a search.
 */
class Mode implements OptionSourceInterface
{
    public const EQUALS = 'equals';
    public const PART_OF = 'part_of';
    public const WORDS_ALL = 'words_all';
    public const WORDS_ANY = 'words_any';

    /**
     * Returns the modes for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: Phrase}>
     */
    public function toOptionArray(): array
    {
        $options = [];

        foreach ($this->toOptions() as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Returns the modes as value => label.
     *
     * @return array<string, Phrase>
     */
    public function toOptions(): array
    {
        return [
            self::EQUALS    => __('Equals'),
            self::WORDS_ALL => __('All Words'),
            self::WORDS_ANY => __('Any Word'),
            self::PART_OF   => __('Part Of')
        ];
    }
}
