<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogSearchRedirect\Plugin\CatalogSearch\Controller\Result;

use FeWeDev\Base\Variables;
use Infrangible\CatalogSearchRedirect\Model\ResourceModel\Query\CollectionFactory;
use Infrangible\CatalogSearchRedirect\Model\RedirectUrl;
use Infrangible\CatalogSearchRedirect\Model\TermMatcher;
use Infrangible\Core\Helper\Stores;
use Magento\CatalogSearch\Controller\Result\Index as Subject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\PhpEnvironment\Response;
use Magento\Framework\UrlInterface;
use Magento\Search\Model\Query;
use Magento\Search\Model\QueryFactory;

/**
 * Redirects searches that match a term, before they are executed.
 */
class Index
{
    /**
     * @param Stores $storeHelper
     * @param RedirectUrl $redirectUrl
     * @param QueryFactory $queryFactory
     * @param CollectionFactory $queryCollectionFactory
     * @param TermMatcher $termMatcher
     * @param UrlInterface $url
     * @param Variables $variables
     */
    public function __construct(
        protected Stores $storeHelper,
        protected RedirectUrl $redirectUrl,
        protected QueryFactory $queryFactory,
        protected CollectionFactory $queryCollectionFactory,
        protected TermMatcher $termMatcher,
        protected UrlInterface $url,
        protected Variables $variables
    ) {
    }

    /**
     * Redirects the search, or executes it if no term matches.
     *
     * @param Subject $subject
     * @param callable $proceed
     *
     * @return mixed
     * @throws LocalizedException
     */
    public function aroundExecute(Subject $subject, callable $proceed): mixed
    {
        $query = $this->queryFactory->get();
        $storeId = $this->variables->intValue($this->storeHelper->getStore()->getId());
        $redirectUrl = $this->getRedirectUrl(
            $this->variables->stringValueOrDefault($query->getQueryText()),
            $storeId
        );

        // a search that is redirected to itself would never end
        if ($redirectUrl === null || $redirectUrl === $this->url->getCurrentUrl()) {
            return $proceed();
        }

        // too short searches are not part of the statistics of Magento
        if ($query instanceof Query && ! $query->isQueryTextShort()) {
            $query->setStoreId($storeId);
            $query->saveIncrementalPopularity();
        }

        $response = $subject->getResponse();

        if ($response instanceof Response) {
            $response->setRedirect($redirectUrl);
        }

        return null;
    }

    /**
     * Returns the address of the first term that matches the search.
     *
     * @param string $queryText
     * @param int $storeId
     *
     * @return string|null
     */
    private function getRedirectUrl(string $queryText, int $storeId): ?string
    {
        if ($queryText === '') {
            return null;
        }

        $collection = $this->queryCollectionFactory->create();
        $collection->addStoreFilter($storeId);
        $collection->addActiveFilter();
        $collection->orderByPosition();

        foreach ($collection->getItems() as $term) {
            $isMatching = $this->termMatcher->matches(
                $queryText,
                $this->variables->stringValueOrDefault($term->getData('text')),
                $this->variables->stringValueOrDefault($term->getData('mode')),
                (bool)$term->getData('case_sensitive')
            );

            if ($isMatching) {
                return $this->redirectUrl->getUrl(
                    $this->variables->stringValueOrDefault($term->getData('redirect_url'))
                );
            }
        }

        return null;
    }
}
