<?php

namespace App\Controller\Book;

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
}
