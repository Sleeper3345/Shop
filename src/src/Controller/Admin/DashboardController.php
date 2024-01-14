<?php

namespace App\Controller\Admin;

use App\Entity\Book\Book;
use App\Entity\Book\BookCategory;
use App\Entity\Currency\Currency;
use App\Entity\Product\Product;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        $routeBuilder = $this->container->get(AdminUrlGenerator::class);
        $url = $routeBuilder->setController(BookCategoryCrudController::class)->generateUrl();

        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Guestbook');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::subMenu('Книги', 'fa fa-book')->setSubItems([
            MenuItem::linkToCrud('Книги', 'fa fa-book', Book::class),
            MenuItem::linkToCrud('Категории', 'fas fa-map-marker-alt', BookCategory::class),
        ]);

        yield MenuItem::subMenu('Валюты', 'fa fa-money')->setSubItems([
            MenuItem::linkToCrud('Валюты', 'fa fa-money', Currency::class),
        ]);

        yield MenuItem::subMenu('Продукты', 'fa fa-folder')->setSubItems([
            MenuItem::linkToCrud('Продукты', 'fa fa-folder', Product::class),
        ]);
    }
}
