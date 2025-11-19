<?php

namespace App\Form;

use App\Entity\TeamCreator;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\File;

class TeamCreatorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('searchUser', SearchUserType::class, [
                'mapped' => false,
            ])
            ->add('name', TextType::class, [
                'label' => '*Nom de l\'équipe',
                'required' => true,
                'attr' => ['placeholder' => 'Les Explorateurs'],
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Le nom de l\'équipe est obligatoire.',
                    ]),
                    new Assert\Length([
                        'min' => 3,
                        'max' => 60,
                        'minMessage' => 'Le nom doit contenir au moins {{ limit }} caractères.',
                    ]),
                ],
            ])

            ->add('avatar', FileType::class, [
                'label' => 'Avatar / Logo',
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

            ->add('save', SubmitType::class, [
                'label' => 'Créer l\'équipe',
                'attr' => ['class' => 'btn btn-primary btn-lg'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TeamCreator::class,
        ]);
    }
}
