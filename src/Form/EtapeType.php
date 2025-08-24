<?php

namespace App\Form;

use App\Entity\Etape;
use App\Entity\EtudeEtConseils;
use App\Repository\EtudeEtConseilsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\Event\PreSetDataEvent;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtapeType extends AbstractType
{
    private $etudeEtConseilsRepository;

    public function __construct(EtudeEtConseilsRepository $etudeEtConseilsRepository)
    {
        $this->etudeEtConseilsRepository = $etudeEtConseilsRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('num', IntegerType::class, [
                'label' => 'Numéro de l\'étape',
                'attr' => ['placeholder' => 'Entrez le numéro de l\'étape'],
                'constraints' => [
                    new NotBlank(['message' => 'Le numéro de l\'étape est requis.']),
                    new Positive([
                        'message' => 'Le numéro doit être un nombre positif',
                    ])
                ]
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'étape',
                'attr' => ['placeholder' => 'Entrez le nom de l\'étape'],
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de l\'étape est requis.']),
                    new Length(['min' => 3, 'max' => 255, 'minMessage' => 'Le nom doit contenir au moins {{ limit }} caractères.', 'maxMessage' => 'Le nom ne peut pas dépasser {{ limit }} caractères.'])
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description de l\'étape',
                'attr' => ['placeholder' => 'Entrez la description de l\'étape'],
                'constraints' => [
                    new NotBlank(['message' => 'La description est obligatoire']),
                    new Length(['max' => 1000, 'maxMessage' => 'La description ne peut pas dépasser {{ limit }} caractères.'])
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etape::class
        ]);
    }
}