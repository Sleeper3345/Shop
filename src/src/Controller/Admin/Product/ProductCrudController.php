<?php

namespace App\Controller\Admin\Product;

use App\Entity\Product\Product;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProductCrudController extends AbstractCrudController
{
    /**
     * @return string
     */
    public static function getEntityFqcn(): string
    {
        return Product::class;
    }

    /**
     * @param string $pageName
     * @return iterable
     */
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('name', 'Название'),
            TextField::new('slug', 'Символьный код'),
            NumberField::new('price', 'Цена'),
            NumberField::new('weight', 'Вес'),
            ImageField::new('image', 'Изображение')
                ->setBasePath('uploads/images/')
                ->setUploadDir('public/uploads/images/')
                ->setUploadedFileNamePattern('product[uuid].[extension]'),
            AssociationField::new('currency', 'Валюта'),
        ];
    }

    /**
     * @param Crud $crud
     * @return Crud
     */
    public function configureCrud(Crud $crud): Crud
    {
        return $crud->setPageTitle(Crud::PAGE_INDEX,
            fn() => 'Список продуктов'
        )->setPageTitle(Crud::PAGE_NEW,
            fn() => 'Добавление продукта'
        )->setPageTitle(Crud::PAGE_EDIT,
            fn() => 'Редактирование продукта'
        );
    }
}
