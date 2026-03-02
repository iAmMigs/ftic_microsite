<?php

namespace App\Form;

use App\Entity\OrgChart;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class OrgChartType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullname', TextType::class, [
                'label' => 'Full Name',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter display name (Including an Honorific)',
                    'autocomplete' => 'off',
                ],
            ])

            ->add('designation', TextType::class, [
                'label' => 'Position',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter Position/Designation',
                    'autocomplete' => 'off'
                ]
            ])

            ->add('image', FileType::class, [
                'label' => 'Display Image',
                'help'  => 'Please upload a photo sized (570 × 570) pixels. Max Upload Size: 1MB.',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            ->add('dept', ChoiceType::class, [
                'label' => 'Department',
                'attr' => [
                    'class' => 'form-control'
                ],
                'choices' => [
                    'Innovation' => 1,
                    'Research' => 2,
                    'Innovation and Research' => 3,
                ],
                'placeholder' => 'Select department',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => OrgChart::class,
        ]);
    }
}
