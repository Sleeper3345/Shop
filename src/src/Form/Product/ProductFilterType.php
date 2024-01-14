<?php

namespace App\Form\Product;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Class ProductFilterType
 * @package App\Form\Product
 */
class ProductFilterType extends AbstractType
{
    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder->add('name', TextType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Название']])
            ->add('price_from', NumberType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Цена, с']])
            ->add('price_to', NumberType::class, ['required' => false, 'label' => false, 'attr' => ['class' => 'form-search-control', 'placeholder' => 'Цена, по']]);
    }

    /**
     * @param OptionsResolver $resolver
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => ProductSearchForm::class,
        ]);
    }
}
