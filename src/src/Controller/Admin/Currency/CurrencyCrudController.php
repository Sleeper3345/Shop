<?php

namespace App\Controller\Admin\Currency;

use App\Entity\Currency\Currency;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Class CurrencyCrudController
 * @package App\Controller\Admin\Currency
 */
class CurrencyCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Currency::class;
    }

    /**
     * @param string $pageName
     * @return iterable
     */
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Название'),
            TextField::new('iso', 'Код ISO'),
            TextField::new('symbol', 'Символ'),
        ];
    }

    /**
     * @param Crud $crud
     * @return Crud
     */
    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setPageTitle(Crud::PAGE_INDEX,
            fn() => 'Список валют'
        )->setPageTitle(Crud::PAGE_NEW,
            fn() => 'Добавление валюты'
        )->setPageTitle(Crud::PAGE_EDIT,
            fn() => 'Редактирование валюты'
        );
    }
}
