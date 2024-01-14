<?php

namespace App\Form\Book;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Class BookFilterType
 * @package App\Form\Book
 */
class BookFilterType extends AbstractType
{
    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('name', TextType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Название']])
            ->add('year_from', IntegerType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Год, с']])
            ->add('year_to', IntegerType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Год, по']]);
    }

    /**
     * @param OptionsResolver $resolver
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BookSearchForm::class,
        ]);
    }
}
