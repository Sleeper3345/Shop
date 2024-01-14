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
     * @param string $slug
     * @return Book|null
     * @throws NonUniqueResultException
     */
    public function getBySlug(string $slug): ?Book
    {
        return $this->createQueryBuilder('i')
            ->where('i.slug = :slug')
            ->setParameter(':slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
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

        if ($searchForm->getYearFrom()) {
            $query->andWhere('i.year >= :year_from')
                ->setParameter(':year_from', $searchForm->getYearFrom());
        }

        if ($searchForm->getYearTo()) {
            $query->andWhere('i.year <= :year_to')
                ->setParameter(':year_to', $searchForm->getYearTo());
        }

        return $query;
    }
}
