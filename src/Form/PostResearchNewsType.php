<?php

namespace App\Form;

use App\Entity\PostResearchNews;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

use Symfony\Component\Validator\Constraints\File as FileConstraint;
use Symfony\Component\Validator\Constraints\Image;

class PostResearchNewsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter Title',
                    'autocomplete' => 'off'
                ]
            ])
            
            ->add('summary', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter Summary',
                    'autocomplete' => 'off'
                ]
            ])

            // ->add('description', TextareaType::class, [
            //     'attr' => [
            //         'class' => 'form-control',
            //         'placeholder' => 'Enter Description'
            //     ]
            // ])

            ->add('description', CKEditorType::class, [
                'label' => 'Description',
                'config' => [
                    'toolbar' => 'full',
                    'removePlugins' => 'exportpdf', // 🔹 disables PDF export feature
                ],
            ])

            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'form-control'
                ]
            ])

            ->add('imgbanner', FileType::class, [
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
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PostResearchNews::class,
        ]);
    }
}
