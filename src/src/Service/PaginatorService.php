<?php

namespace App\Service;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use JetBrains\PhpStorm\ArrayShape;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\InputBag;
use Symfony\Component\HttpFoundation\Request;

/**
 * Class PaginatorService
 * @package App\Service
 */
class PaginatorService
{
    private ServiceEntityRepository $repository;

    /**
     * PaginatorService constructor.
     * @param ServiceEntityRepository $repository
     */
    public function __construct(ServiceEntityRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param InputBag $query
     * @return array
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    #[ArrayShape(['pagination' => "int|mixed|string", 'maxPages' => "float", 'currentPage' => "int"])] public function paginate(InputBag $query): array
    {
        $page = $query->getInt('page', 1);
        $limit = 10;

        $pagination = $this->repository->createQueryBuilder('i')
            ->orderBy('i.id', 'ASC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        $totalItems = $this->repository->createQueryBuilder('i')
            ->select('count(i.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $maxPages = ceil($totalItems / $limit);

        return [
            'pagination' => $pagination,
            'maxPages' => $maxPages,
            'currentPage' => $page,
        ];
    }
}
