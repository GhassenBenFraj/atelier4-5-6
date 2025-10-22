<?php
// src/Form/AuthorSearchType.php

namespace App\Form;

use App\Model\AuthorSearch;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class AuthorSearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('minBooks', IntegerType::class, [
                'label' => 'Nombre minimum de livres',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'min' => 0,
                    'placeholder' => 'Ex: 0'
                ]
            ])
            ->add('maxBooks', IntegerType::class, [
                'label' => 'Nombre maximum de livres',
                'required' => true,
                'attr' => [
                    'class' => 'form-control',
                    'min' => 0,
                    'placeholder' => 'Ex: 10'
                ]
            ])
            ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AuthorSearch::class,
            'method' => 'POST',
        ]);
    }
}