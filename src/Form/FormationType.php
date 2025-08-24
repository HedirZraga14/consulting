<?php

namespace App\Form;

use App\Entity\Formation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\OptionsResolver\OptionsResolver;


class FormationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la formation',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le nom est obligatoire',
                    ]),
                    new Length([
                        'min' => 3,
                        'max' => 255,
                        'minMessage' => 'Le nom doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'Le nom ne doit pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type de formation',
                'choices' => [
                    'Formation professionnelle' => 'professionnelle',
                    'Formation continue' => 'continue',
                    'Formation certifiante' => 'certifiante',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Le type est obligatoire',
                    ]),
                ],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (en heures)',
                'constraints' => [
                    new NotBlank([
                        'message' => 'La durée est obligatoire',
                    ]),
                    new Positive([
                        'message' => 'La durée doit être un nombre positif',
                    ]),
                ],
            ])
            ->add('cible', TextType::class, [
                'label' => 'Public cible',
                'constraints' => [
                    new NotBlank([
                        'message' => 'La cible est obligatoire',
                    ]),
                    new Length([
                        'min' => 3,
                        'max' => 255,
                        'minMessage' => 'La cible doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'La cible ne doit pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('categorie', TextType::class, [
                'label' => 'Catégorie',
                'constraints' => [
                    new NotBlank([
                        'message' => 'La catégorie est obligatoire',
                    ]),
                    new Length([
                        'min' => 3,
                        'max' => 255,
                        'minMessage' => 'La catégorie doit contenir au moins {{ limit }} caractères',
                        'maxMessage' => 'La catégorie ne doit pas dépasser {{ limit }} caractères',
                    ]),
                ],
            ])
            ->add('image', FileType::class, [
                'label' => 'Image (optionnel)',
                'required' => false,
                'mapped' => false,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'constraints' => [
                    new NotBlank([
                        'message' => 'La description est obligatoire',
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Formation::class,
        ]);
    }
}
