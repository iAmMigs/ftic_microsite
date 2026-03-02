<?php

namespace App\Form;

use App\Entity\ProgArticle;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;

class ProgArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // ->add('program')
            ->add('title', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Enter Title',
                    'autocomplete' => 'off'
                ]
            ])

            ->add('content', CKEditorType::class, [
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

            ->add('images', ArticleImageType::class, [
                'mapped' => false, // we’ll handle image upload manually
                'label' => 'Article Images',
            ]);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProgArticle::class,
        ]);
    }
}
