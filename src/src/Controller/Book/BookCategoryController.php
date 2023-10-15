<?php

namespace App\Controller\Book;

use Elastica\Util;
use FOS\ElasticaBundle\Finder\TransformedFinder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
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
    public function search(Request $request, TransformedFinder $bookCategoriesFinder): Response
    {
        $query = $request->query->get('q');

        $search = Util::escapeTerm($query);

        $result = $bookCategoriesFinder->findHybrid($search, 10);
        $data = [];

        foreach ($result as $item) {
            $data[] = $item->getResult()->getData();
        }

        return $this->render('book_category/search.html.twig', [
            'query' => $query,
            'data' => $data,
        ]);
    }
}
