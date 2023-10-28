<?php

namespace App\Controller\Search;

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
    protected $finder;

    /**
     * SearchController constructor.
     * @param TransformedFinder $finder
     */
    public function __construct(TransformedFinder $finder)
    {
        $this->finder = $finder;
    }

    #[Route('/search', name: 'app_search')]
    public function search(Request $request): Response
    {
        $query = $request->query->get('q');

        $search = Util::escapeTerm($query);

        $result = $this->finder->findHybrid($search, 10);
        $data = [];

        foreach ($result as $item) {
            $data[] = $item->getResult()->getData();
        }

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'data' => $data,
        ]);
    }
}
