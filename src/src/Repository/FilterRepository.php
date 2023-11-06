<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

/**
 * Class FilterRepository
 * @package App\Repository
 */
abstract class FilterRepository extends ServiceEntityRepository
{
    /**
     * @param $searchForm
     * @param int $page
     * @param int $limit
     * @return mixed
     */
    public abstract function getDataByFilters($searchForm, int $page, int $limit): mixed;

    /**
     * @param $searchForm
     * @return string|int|bool|float|null
     */
    public abstract function getDataCountByFilters($searchForm): string|int|bool|null|float;
}
