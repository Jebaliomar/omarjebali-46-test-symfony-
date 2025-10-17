<?php

namespace App\Form;

use App\Entity\Gardenomarjebali;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GradenType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('location', TextType::class)
            ->add('status', CheckboxType::class, [
                'required' => false,
                'label' => 'Active ?',
            ])
            ->add('visitdate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Visit Date',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Gardenomarjebali::class,
        ]);
    }
}
