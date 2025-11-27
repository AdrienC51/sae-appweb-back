<?php

namespace App\Form\PuzzleAnswer;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PuzzleMcqType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('question', TextType::class)
            ->add('answer1', TextType::class, [
                'required' => true,
            ])
            ->add('answer1IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer2', TextType::class, [
                'required' => true,
            ])
            ->add('answer2IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer3', TextType::class, [
                'required' => false,
            ])
            ->add('answer3IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer4', TextType::class, [
                'required' => false,
            ])
            ->add('answer4IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer5', TextType::class, [
                'required' => false,
            ])
            ->add('answer5IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer6', TextType::class, [
                'required' => false,
            ])
            ->add('answer6IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer7', TextType::class, [
                'required' => false,
            ])
            ->add('answer7IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
            ->add('answer8', TextType::class, [
                'required' => false,
            ])
            ->add('answer8IsCorrect', CheckboxType::class, [
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
