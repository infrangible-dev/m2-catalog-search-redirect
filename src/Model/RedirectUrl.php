<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Model;

use Infrangible\Core\Helper\Url;

/**
 * Creates the address of a redirect.
 */
class RedirectUrl
{
    /**
     * @param Url $urlHelper
     */
    public function __construct(protected Url $urlHelper)
    {
    }

    /**
     * Returns the address of a page of another website, or of a path in the shop.
     *
     * @param string $target
     *
     * @return string
     */
    public function getUrl(string $target): string
    {
        if (preg_match('#^(https?://)([^/?\#]+)(.*)$#is', $target, $matches) !== 1) {
            return $this->urlHelper->getDirectUrl(ltrim($target, '/'));
        }

        // addresses in headers can only contain ASCII characters
        return $matches[1] . (idn_to_ascii($matches[2]) ?: $matches[2]) . preg_replace_callback(
            '/[^\x21-\x7E]+/',
            static fn(array $match): string => rawurlencode($match[0]),
            $matches[3]
        );
    }
}
