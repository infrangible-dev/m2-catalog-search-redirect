# Infrangible Catalog Search Redirect

Redirects searches in the shop to a certain page, for example the search "opening hours" to a CMS page or "sale" to a
category.

## Features

- Four ways to compare a term with a search:
  - **Equals**: the search is equal to the term.
  - **Part Of**: the term is somewhere in the search.
  - **All Words**: all words of the term are in the search, in any order.
  - **Any Word**: at least one word of the term is in the search.
- An asterisk in a term stands for any number of letters and digits, for example `shoe*` for "shoe" and "shoes".
- Terms can be case-sensitive.
- The target is a page of the shop or of another website.
- Redirected searches are part of the search term statistics of Magento.

## Configuration

Infrangible > Search Redirect > Terms. Each term belongs to one store view; create it several times for more store
views.

- **Redirect Url**: an address with `http://` or `https://`, or a path in the shop, for example `sale.html`.
- **Position**: the terms are checked in this order, and the first matching one is used.
- **Active**: only active terms are used.

## Good to know

- The search is not executed if it is redirected.
- Magento can keep the result pages of popular searches in the page cache. If you add or change a term, the page cache
  is marked as invalidated; flush it so that these searches are redirected as well.
- A term that points to its own search is ignored, because the redirect would never end.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-search-redirect
bin/magento module:enable Infrangible_CatalogSearchRedirect
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Search Redirect is licensed under the MIT License - see the LICENSE file for details.
