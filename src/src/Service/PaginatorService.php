<?php

namespace App\Service;

use App\Repository\FilterRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use JetBrains\PhpStorm\ArrayShape;
use Symfony\Component\HttpFoundation\InputBag;

/**
 * Class PaginatorService
 * @package App\Service
 */
class PaginatorService
{
    private const PAGE_LIMIT = 5;

    private FilterRepository $repository;

    /**
     * PaginatorService constructor.
     * @param FilterRepository $repository
     */
    public function __construct(FilterRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param InputBag $query
     * @param $searchForm
     * @param int|null $pageLimit
     * @return array
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    #[ArrayShape(['pagination' => "int|mixed|string", 'maxPages' => "float", 'currentPage' => "int"])] public function paginate(InputBag $query, $searchForm, int $pageLimit = null): array
    {
        $page = $query->getInt('page', 1);
        $limit = $pageLimit ?? static::PAGE_LIMIT;

        $totalItems = $this->repository->getDataCountByFilters($searchForm);

        $maxPages = ceil($totalItems / $limit);

        return [
            'pagination' => $this->repository->getDataByFilters($searchForm, $page, $limit),
            'maxPages' => $maxPages,
            'currentPage' => $page,
        ];
    }
}
