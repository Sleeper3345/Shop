<?php

namespace App\Controller\Product;

use App\Form\Product\ProductFilterType;
use App\Repository\Product\ProductRepository;
use App\Service\PaginatorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class ProductController
 * @package App\Controller\Product
 */
class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_product')]
    public function index(Request $request, ProductRepository $repository): Response
    {
        $form = $this->createForm(ProductFilterType::class, null,  [
            'action' => $this->generateUrl('app_product'),
            'method' => 'GET',
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $searchForm = $form->getData();
        } else {
            $searchForm = null;
        }

        $paginatorService = new PaginatorService($repository);

        return $this->render('product/index.html.twig', array_merge(
            ['form' => $form->createView()],
            $paginatorService->paginate($request->query, $searchForm)
        ));
    }

    #[Route('/product/view/{slug}', name: 'app_product_view')]
    public function view(string $slug, ProductRepository $repository): Response
    {
        return $this->render('product/view.html.twig', [
            'product' => $repository->getBySlug($slug),
        ]);
    }
}
