<?php

namespace App\Controller\Admin\Book;

use App\Entity\Book\Book;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * Class BookCrudController
 * @package App\Controller\Admin\Book
 */
class BookCrudController extends AbstractCrudController
{
    /**
     * @return string
     */
    public static function getEntityFqcn(): string
    {
        return Book::class;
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
            IntegerField::new('pages_count', 'Количество страниц'),
            TextField::new('year', 'Год'),
            ImageField::new('image', 'Изображение')
                ->setBasePath('uploads/images/')
                ->setUploadDir('public/uploads/images/')
                ->setUploadedFileNamePattern('book[uuid].[extension]'),
            AssociationField::new('categories', 'Категории'),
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
            fn() => 'Список книг'
        )->setPageTitle(Crud::PAGE_NEW,
            fn() => 'Добавление книги'
        )->setPageTitle(Crud::PAGE_EDIT,
            fn() => 'Редактирование книги'
        );
    }
}
