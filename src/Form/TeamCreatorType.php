<?php

namespace App\Form;

use App\Entity\Team;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\File;

class TeamCreatorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => '*Nom de l\'équipe',
                'required' => true,
                'attr' => ['placeholder' => 'Les Mousquetaires'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nom de l\'équipe est obligatoire.']),
                    new Assert\Length(['max' => 255]),
                ],
            ])
            ->add('acronym', TextType::class, [
                'label' => 'Acronyme',
                'required' => false,
                'attr' => ['placeholder' => 'LM'],
                'constraints' => [
                    new Assert\Length(['max' => 10]),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['placeholder' => 'Parlez de votre équipe...'],
                'constraints' => [
                    new Assert\Length(['max' => 2000]),
                ],
            ])
            ->add('website', UrlType::class, [
                'label' => 'Site web',
                'required' => false,
                'attr' => ['placeholder' => 'https://example.com'],
            ])
            ->add('logo', FileType::class, [
                'label' => 'Logo',
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'class' => 'custom-file-input',
                    'accept' => 'image/*',
                ],
                'constraints' => [
                    new File([
                        'maxSize' => '4M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Formats autorisés : JPEG, PNG, WEBP',
                    ]),
                ],
            ])
            ->add('maxMembers', IntegerType::class, [
                'label' => 'Nombre max de membres',
                'required' => true,
                'attr' => ['min' => 1, 'max' => 100],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Le nombre maximum de membres est obligatoire.']),
                    new Assert\Range([
                        'min' => 1,
                        'max' => 100,
                        'minMessage' => 'Doit être au moins {{ limit }}.',
                        'maxMessage' => 'Doit être au plus {{ limit }}.',
                    ]),
                ],
            ])
            ->add('isPrivate', CheckboxType::class, [
                'label' => 'Équipe privée',
                'required' => false,
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Créer l\'équipe',
                'attr' => ['class' => 'btn btn-primary'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Team::class,
        ]);
    }
}
