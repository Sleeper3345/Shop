<?php

namespace App\Repository\Search;

use Elastica\Query\MatchQuery;
use FOS\ElasticaBundle\Repository;
use Pagerfanta\Pagerfanta;

/**
 * Class SearchRepository
 * @package App\Repository\Search
 */
class SearchRepository extends Repository
{
    /**
     * @param string $searchTerm
     * @param int $page
     * @param int $limit
     * @return Pagerfanta|null
     */
    public function search(string $searchTerm, int $page = 1, int $limit = 1): ?Pagerfanta
    {
        if ($searchTerm) {
            $fieldQuery = new MatchQuery();
            $fieldQuery->setFieldQuery('name', $searchTerm);
            $items = $this->findPaginated($fieldQuery);
            $items->setMaxPerPage($limit);
            $items->setCurrentPage($page);

            return $items;
        }

        return null;
    }
}
