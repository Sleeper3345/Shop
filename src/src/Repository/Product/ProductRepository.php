<?php

namespace App\Repository\Product;

use App\Entity\Product\Product;
use App\Form\Product\ProductSearchForm;
use App\Repository\FilterRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 *
 * @method Product|null find($id, $lockMode = null, $lockVersion = null)
 * @method Product|null findOneBy(array $criteria, array $orderBy = null)
 * @method Product[]    findAll()
 * @method Product[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProductRepository extends FilterRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * @param string $slug
     * @return Product|null
     * @throws NonUniqueResultException
     */
    public function getBySlug(string $slug): ?Product
    {
        return $this->createQueryBuilder('i')
            ->where('i.slug = :slug')
            ->setParameter(':slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @param ProductSearchForm|null $searchForm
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
     * @param ProductSearchForm|null $searchForm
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
     * @param ProductSearchForm $searchForm
     * @return QueryBuilder
     */
    private function applyFilter(QueryBuilder $query, ProductSearchForm $searchForm): QueryBuilder
    {
        if ($searchForm->getName()) {
            $query->andWhere($query->expr()->like('i.name', ':name'))
                ->setParameter(':name', '%' . $searchForm->getName() . '%');
        }

        if ($searchForm->getPriceFrom()) {
            $query->andWhere('i.price >= :price_from')
                ->setParameter(':price_from', $searchForm->getPriceFrom());
        }

        if ($searchForm->getPriceTo()) {
            $query->andWhere('i.price <= :price_to')
                ->setParameter(':price_to', $searchForm->getPriceTo());
        }

        return $query;
    }
}
