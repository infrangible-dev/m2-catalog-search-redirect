<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Test\Unit\Model;

use Infrangible\CatalogSearchRedirect\Model\RedirectUrl;
use Infrangible\Core\Helper\Url;
use PHPUnit\Framework\TestCase;

/**
 * Tests the addresses of redirects.
 */
class RedirectUrlTest extends TestCase
{
    /**
     * Paths belong to the shop, other addresses only contain ASCII characters.
     *
     * @return void
     */
    public function testGetUrl(): void
    {
        $urlHelper = $this->createStub(Url::class);
        $urlHelper->method('getDirectUrl')->willReturnCallback(
            static fn(string $path): string => 'https://shop.example/' . $path
        );

        $redirectUrl = new RedirectUrl($urlHelper);

        $this->assertSame('https://shop.example/sale.html', $redirectUrl->getUrl('sale.html'));
        $this->assertSame('https://shop.example/sale.html', $redirectUrl->getUrl('/sale.html'));
        $this->assertSame('https://www.example.com/x?a=1#b', $redirectUrl->getUrl('https://www.example.com/x?a=1#b'));
        $this->assertSame(
            'https://www.xn--mller-kva.example/gr%C3%BC%C3%9Fe',
            $redirectUrl->getUrl('https://www.müller.example/grüße')
        );
    }
}
