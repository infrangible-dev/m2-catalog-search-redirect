# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-backend-widget` 4.0, `infrangible/m2-foundation` 3.0 and `infrangible/m2-core` 5.0.
- The class `Infrangible\CatalogSearchRedirect\Helper\Data` is replaced by
  `Infrangible\CatalogSearchRedirect\Model\Config\Source\Mode`.
- The plugin of the search does not contain the comparison anymore; it is in the class
  `Infrangible\CatalogSearchRedirect\Model\TermMatcher`.

### Fixed

- Terms with umlauts and other special letters only matched searches with the same upper and lower case letters.
- An asterisk did not stand for umlauts and other special letters.
- Several spaces in a term counted as a word: "Any Word" matched other searches with several spaces, "All Words" did not
  match at all.
- A term that points to its own search caused an endless redirect.
- Addresses with umlauts in the domain were used as a path in the shop, and paths that start with a slash got two of
  them.
- The form allowed the selection of several store views, but only saved the first one.
- The form saved empty terms, unknown modes and store views and invalid positions, and cut long texts off.
- The creation and change dates of the terms were not saved.
- The grid did not offer to delete several terms at once.
- Redirects of popular searches were missing in the search term statistics.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core`, `infrangible/m2-foundation` and the used
  Magento modules.

### Changed

- The table is declared in `db_schema.xml`. The terms are kept.

### Added

- Hints in the form.
- Translations into 24 languages and regions.
- Unit tests.
