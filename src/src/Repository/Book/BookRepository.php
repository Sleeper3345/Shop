<?php

namespace App\Repository\Book;

use App\Entity\Book\Book;
use App\Form\Book\BookSearchForm;
use App\Repository\FilterRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 *
 * @method Book|null find($id, $lockMode = null, $lockVersion = null)
 * @method Book|null findOneBy(array $criteria, array $orderBy = null)
 * @method Book[]    findAll()
 * @method Book[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BookRepository extends FilterRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    /**
     * @param BookSearchForm|null $searchForm
     * @param int $page
     * @param int $limit
     * @return mixed
     */
    public function getDataByFilters($searchForm, int $page, int $limit): mixed
    {
        $paginationQuery = $this->createQueryBuilder('i')
            ->orderBy('i.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        if ($searchForm) {
            $paginationQuery = $this->applyFilter($paginationQuery, $searchForm);
        }

        return $paginationQuery->getQuery()
            ->getResult();
    }

    /**
     * @param BookSearchForm|null $searchForm
     * @return string|int|bool|float|null
     * @throws NoResultException
     * @throws NonUniqueResultException
     */
    public function getDataCountByFilters($searchForm): string|int|bool|null|float
    {
        $totalItemsQuery = $this->createQueryBuilder('i')
            ->select('count(i.id)');

        if ($searchForm) {
            $totalItemsQuery = $this->applyFilter($totalItemsQuery, $searchForm);
        }

        return $totalItemsQuery->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * @param QueryBuilder $query
     * @param BookSearchForm $searchForm
     * @return QueryBuilder
     */
    private function applyFilter(QueryBuilder $query, BookSearchForm $searchForm): QueryBuilder
    {
        if ($searchForm->getName()) {
            $query->andWhere($query->expr()->like('i.name', ':name'))
                ->setParameter(':name', '%' . $searchForm->getName() . '%');
        }

        return $query;
    }
}
