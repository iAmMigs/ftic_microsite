<?php

namespace App\Form;

use App\Entity\Programs;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

use Symfony\Component\Validator\Constraints\File as FileConstraint;
use Symfony\Component\Validator\Constraints\Image;

class ProgramsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('progname', TextType::class, [
                'label' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Program Name',
                    'autocomplete' => 'off'
                ]
            ])

            ->add('progdesc', TextareaType::class, [
                'label' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Program Description'
                ]
            ])

            ->add('image', FileType::class, [
                'required' => false,
                'mapped' => false,
                'constraints' => [
                    new Image([
                        'maxSize' => '7M',
                        'minWidth' => 750,
                        'maxWidth' => 750,
                        'minHeight' => 500,
                        'maxHeight' => 500,
                        'minWidthMessage' => 'Image must be exactly 750x500 Pixels.',
                        'maxWidthMessage' => 'Image must be exactly 750x500 Pixels.',
                        'minHeightMessage' => 'Image must be exactly 750x500 Pixels.',
                        'maxHeightMessage' => 'Image must be exactly 750x500 Pixels.',
                    ])
                ],
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'attr' => [
                    'class' => 'form-control'
                ],
                'choices' => [
                    'Active' => 1,
                    'Not Active' => 2,
                ],
                'placeholder' => 'Select status',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Programs::class,
        ]);
    }
}
