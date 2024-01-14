<?php

namespace App\Controller\Book;

use App\Form\Book\BookFilterType;
use App\Repository\Book\BookRepository;
use App\Service\PaginatorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class BookController
 * @package App\Controller\Book
 */
class BookController extends AbstractController
{
    #[Route('/book', name: 'app_book')]
    public function index(Request $request, BookRepository $repository): Response
    {
        $form = $this->createForm(BookFilterType::class, null,  [
            'action' => $this->generateUrl('app_book'),
            'method' => 'GET',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $searchForm = $form->getData();
        } else {
            $searchForm = null;
        }

        $paginatorService = new PaginatorService($repository);

        return $this->render('book/index.html.twig', array_merge(
            ['form' => $form->createView()],
            $paginatorService->paginate($request->query, $searchForm)
        ));
    }

    #[Route('/book/view/{slug}', name: 'app_book_view')]
    public function view(string $slug, BookRepository $repository): Response
    {
        return $this->render('book/view.html.twig', [
            'book' => $repository->getBySlug($slug),
        ]);
    }
}
