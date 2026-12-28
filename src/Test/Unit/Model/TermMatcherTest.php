<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Test\Unit\Model;

use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;
use Infrangible\CatalogSearchRedirect\Model\TermMatcher;
use PHPUnit\Framework\TestCase;

/**
 * Tests which searches match a term.
 */
class TermMatcherTest extends TestCase
{
    /**
     * The whole search has to be equal to the term.
     *
     * @return void
     */
    public function testEquals(): void
    {
        $this->assertMatches('CAFÉ', 'Café', Mode::EQUALS);
        $this->assertMatches(' red   shoes ', 'red shoes', Mode::EQUALS);
        $this->assertMatchesNot('red shoes', 'shoes', Mode::EQUALS);
        $this->assertMatchesNot('axb', 'a.b', Mode::EQUALS);
    }

    /**
     * An asterisk stands for letters and digits, also for special ones, but not for spaces.
     *
     * @return void
     */
    public function testAsterisk(): void
    {
        $this->assertMatches('cafés', 'caf*', Mode::EQUALS);
        $this->assertMatches('café', 'café*', Mode::EQUALS);
        $this->assertMatchesNot('café bar', 'caf*', Mode::EQUALS);
    }

    /**
     * The term is somewhere in the search.
     *
     * @return void
     */
    public function testPartOf(): void
    {
        $this->assertMatches('new snowboards', 'Snow', Mode::PART_OF);
        $this->assertMatchesNot('snw', 'Snow', Mode::PART_OF);
    }

    /**
     * All words or one of the words are in the search; spaces are no words.
     *
     * @return void
     */
    public function testWords(): void
    {
        $this->assertMatches('shoes in red', 'red  shoes', Mode::WORDS_ALL);
        $this->assertMatchesNot('red hat', 'red shoes', Mode::WORDS_ALL);
        $this->assertMatches('red hat', 'red shoes', Mode::WORDS_ANY);
        $this->assertMatchesNot('blue  hat', 'red  shoes', Mode::WORDS_ANY);
    }

    /**
     * Upper and lower case letters are only different if the term is case-sensitive.
     *
     * @return void
     */
    public function testCaseSensitive(): void
    {
        $termMatcher = new TermMatcher();

        $this->assertTrue($termMatcher->matches('Café', 'Café', Mode::EQUALS, true));
        $this->assertFalse($termMatcher->matches('café', 'Café', Mode::EQUALS, true));
    }

    /**
     * Terms without words and with unknown modes never match.
     *
     * @return void
     */
    public function testInvalidTerms(): void
    {
        $this->assertMatchesNot('red', ' ', Mode::PART_OF);
        $this->assertMatchesNot('red', 'red', 'unknown');
    }

    /**
     * Checks that a search matches a term.
     *
     * @param string $queryText
     * @param string $term
     * @param string $mode
     *
     * @return void
     */
    private function assertMatches(string $queryText, string $term, string $mode): void
    {
        $this->assertTrue((new TermMatcher())->matches($queryText, $term, $mode, false));
    }

    /**
     * Checks that a search does not match a term.
     *
     * @param string $queryText
     * @param string $term
     * @param string $mode
     *
     * @return void
     */
    private function assertMatchesNot(string $queryText, string $term, string $mode): void
    {
        $this->assertFalse((new TermMatcher())->matches($queryText, $term, $mode, false));
    }
}
