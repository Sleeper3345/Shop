<?php

namespace App\Controller\Search;

use App\Repository\Search\SearchRepository;
use Elastica\Util;
use FOS\ElasticaBundle\Finder\TransformedFinder;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * Class SearchController
 * @package App\Controller\Search
 */
class SearchController extends AbstractController
{
    protected SearchRepository $searchRepository;

    /**
     * SearchController constructor.
     * @param SearchRepository $searchRepository
     */
    public function __construct(SearchRepository $searchRepository)
    {
        $this->searchRepository = $searchRepository;
    }

    #[Route('/search', name: 'app_search')]
    public function search(Request $request): Response
    {
        $query = $request->query->get('q');
        $page = $request->query->get('page') ?? 1;

        $data = $this->searchRepository->search($query, $page);

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'data' => $data->getCurrentPageResults(),
        ]);
    }
}
