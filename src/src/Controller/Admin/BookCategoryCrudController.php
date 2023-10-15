<?php

namespace App\Controller\Admin;

use App\Entity\Book\BookCategory;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Class BookCategoryCrudController
 * @package App\Controller\Admin
 */
class BookCategoryCrudController extends AbstractCrudController
{
    /**
     * @return string
     */
    public static function getEntityFqcn(): string
    {
        return BookCategory::class;
    }

    /**
     * @param string $pageName
     * @return iterable
     */
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Название'),
        ];
    }

    /**
     * @param Crud $crud
     * @return Crud
     */
    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setPageTitle(Crud::PAGE_INDEX,
            fn() => 'Список категорий'
        )->setPageTitle(Crud::PAGE_NEW,
            fn() => 'Добавление категории'
        )->setPageTitle(Crud::PAGE_EDIT,
            fn() => 'Редактирование категории'
        );
    }
}
