<?php

namespace App\Controller\Book;

use Elastica\Util;
use FOS\ElasticaBundle\Finder\TransformedFinder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class BookCategoryController
 * @package App\Controller\Book
 */
class BookCategoryController extends AbstractController
{
    #[Route('/book/category', name: 'app_book_category')]
    public function index(): Response
    {
        return $this->render('book_category/index.html.twig', [
            'controller_name' => 'BookCategoryController',
        ]);
    }

    #[Route('/book/category/search', name: 'app_book_category_search')]
    public function search(TransformedFinder $bookCategoriesFinder): Response
    {
        $search = Util::escapeTerm('новая');

        $result = $bookCategoriesFinder->findHybrid($search, 10);

        foreach ($result as $item) {
            var_dump($item->getResult());die;
        }

        return $this->render('book_category/search.html.twig', [
            'controller_name' => 'SearchController',
        ]);
    }
}
