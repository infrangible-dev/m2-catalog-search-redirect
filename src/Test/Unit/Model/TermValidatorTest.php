<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode;
use Infrangible\CatalogSearchRedirect\Model\Query;
use Infrangible\CatalogSearchRedirect\Model\TermValidator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of terms before they are saved.
 */
#[AllowMockObjectsWithoutExpectations]
class TermValidatorTest extends TestCase
{
    /**
     * Valid values are saved without unnecessary spaces.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testValidTerm(): void
    {
        $query = $this->validate(['text' => ' red   shoes ', 'redirect_url' => ' /sale.html ', 'position' => '05']);

        $this->assertSame('red shoes', $query->getData('text'));
        $this->assertSame('/sale.html', $query->getData('redirect_url'));
        $this->assertSame(5, $query->getData('position'));
        $this->assertSame(1, $query->getData('store_id'));
    }

    /**
     * Invalid values are not accepted.
     *
     * @return void
     */
    public function testInvalidTerms(): void
    {
        $this->assertInvalid(['text' => ' ']);
        $this->assertInvalid(['text' => str_repeat('ä', 256)]);
        $this->assertInvalid(['store_id' => '9']);
        $this->assertInvalid(['store_id' => '0']);
        $this->assertInvalid(['mode' => 'unknown']);
        $this->assertInvalid(['position' => '-1']);
        $this->assertInvalid(['redirect_url' => '']);
        $this->assertInvalid(['redirect_url' => 'javascript:alert(1)']);
    }

    /**
     * Checks that a term with these values is not accepted.
     *
     * @param array $data
     * @phpstan-param array<string, string> $data
     *
     * @return void
     */
    private function assertInvalid(array $data): void
    {
        $isValid = true;

        try {
            $this->validate($data);
        } catch (LocalizedException) {
            $isValid = false;
        }

        $this->assertFalse($isValid);
    }

    /**
     * Validates a term that is valid apart from the given values.
     *
     * @param array $data
     * @phpstan-param array<string, string> $data
     *
     * @return Query
     * @throws LocalizedException
     */
    private function validate(array $data): Query
    {
        $storeManager = $this->createStub(StoreManagerInterface::class);
        $storeManager->method('getStores')->willReturn([1 => $this->createStub(StoreInterface::class)]);

        $query = $this->createPartialMock(Query::class, []);
        $query->setData(
            $data + [
                'text'         => 'red',
                'store_id'     => '1',
                'mode'         => Mode::EQUALS,
                'redirect_url' => 'https://www.example.com/',
                'position'     => '0'
            ]
        );

        (new TermValidator($storeManager, new Mode(), new Variables()))->validate($query);

        return $query;
    }
}
