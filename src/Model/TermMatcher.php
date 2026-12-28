<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model;

use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;

/**
 * Compares searches with terms. An asterisk in a term stands for any number of letters and digits.
 */
class TermMatcher
{
    /**
     * Checks if a search matches a term.
     *
     * @param string $queryText
     * @param string $term
     * @param string $mode
     * @param bool $isCaseSensitive
     *
     * @return bool
     */
    public function matches(string $queryText, string $term, string $mode, bool $isCaseSensitive): bool
    {
        $queryWords = $this->getWords($queryText);
        $termWords = $this->getWords($term);

        if ($queryWords === [] || $termWords === []) {
            return false;
        }

        if ($mode === Mode::EQUALS || $mode === Mode::PART_OF) {
            return $this->matchesText(
                implode(' ', $queryWords),
                implode(' ', $termWords),
                $mode === Mode::PART_OF,
                $isCaseSensitive
            );
        }

        if ($mode !== Mode::WORDS_ALL && $mode !== Mode::WORDS_ANY) {
            return false;
        }

        $matchingWords = array_filter(
            $termWords,
            fn(string $termWord): bool => $this->matchesAnyWord($queryWords, $termWord, $isCaseSensitive)
        );

        return $mode === Mode::WORDS_ANY ? $matchingWords !== [] : count($matchingWords) === count($termWords);
    }

    /**
     * Checks if one of the words of a search matches the word of a term.
     *
     * @param string[] $queryWords
     * @param string $termWord
     * @param bool $isCaseSensitive
     *
     * @return bool
     */
    private function matchesAnyWord(array $queryWords, string $termWord, bool $isCaseSensitive): bool
    {
        foreach ($queryWords as $queryWord) {
            if ($this->matchesText($queryWord, $termWord, false, $isCaseSensitive)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Checks if a text matches a term, or contains it.
     *
     * @param string $text
     * @param string $term
     * @param bool $isPart
     * @param bool $isCaseSensitive
     *
     * @return bool
     */
    private function matchesText(string $text, string $term, bool $isPart, bool $isCaseSensitive): bool
    {
        $pattern = str_replace('\*', '[\p{L}\p{M}\p{N}]*', preg_quote($term, '/'));

        return preg_match(
            sprintf($isPart ? '/%s/u%s' : '/^%s$/Du%s', $pattern, $isCaseSensitive ? '' : 'i'),
            $text
        ) === 1;
    }

    /**
     * Returns the words of a text.
     *
     * @param string $text
     *
     * @return string[]
     */
    private function getWords(string $text): array
    {
        return preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }
}
