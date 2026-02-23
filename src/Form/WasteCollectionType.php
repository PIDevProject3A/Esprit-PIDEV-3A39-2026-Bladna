<?php

namespace App\Form;

use App\Entity\WasteCollection;
use App\Enum\WasteType;
use App\Enum\CollectionStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Exception\TransformationFailedException;

class WasteCollectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('location', TextType::class, [
                'label' => 'Localisation',
                'attr' => ['class' => 'form-control'],
                'constraints' => [
                    new Assert\Regex([
                        'pattern' => '/[a-zA-ZÀ-ÿ\s]+/',
                        'message' => 'La localisation doit contenir au moins des lettres',
                    ]),
                ],
            ])
            ->add('quantity', NumberType::class, [
                'label' => 'Quantité',
                'html5' => true,
                'attr' => ['class' => 'form-control']
            ])
            ->add('unit', ChoiceType::class, [
                'label' => 'Unité',
                'choices' => [
                    'Kilogrammes (kg)' => 'kg',
                    'Tonnes (ton)' => 'ton',
                    'Litres (liter)' => 'liter'
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('collectionDate', DateTimeType::class, [
                'label' => 'Date de collecte',
                'widget' => 'single_text',
                'html5' => true,
                'attr' => ['class' => 'form-control']
            ])
            ->add('gpsLocation', TextType::class, [
                'label' => 'Coordonnées GPS',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: 36.8065, 10.1815']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 3]
            ])
            ->add('image', FileType::class, [
                'label' => "Image du déchet",
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'form-control', 'id' => 'wasteImageInput'],
            ]);

        $wasteTypeChoices = [];
        foreach (WasteType::cases() as $wasteType) {
            $wasteTypeChoices[$wasteType->getLabel()] = $wasteType->value;
        }
        
        $builder->add('wasteType', ChoiceType::class, [
            'label' => 'Type de déchet',
            'choices' => $wasteTypeChoices,
            'attr' => ['class' => 'form-select']
        ]);
        
        $builder->get('wasteType')->addModelTransformer(new CallbackTransformer(
            function (?WasteType $wasteType): ?string {
                return $wasteType?->value;
            },
            function (?string $value): ?WasteType {
                if (null === $value || '' === $value) {
                    return null;
                }
                try {
                    return WasteType::from($value);
                } catch (\ValueError $e) {
                    throw new TransformationFailedException(sprintf('Invalid waste type "%s"', $value));
                }
            }
        ));

        
        // Seulement "En attente" (défaut à la création) et "Terminée" (pour modification)
        $statusChoices = [
            CollectionStatus::PENDING->getLabel() => CollectionStatus::PENDING->value,
            CollectionStatus::COMPLETED->getLabel() => CollectionStatus::COMPLETED->value,
        ];

        $builder->add('status', ChoiceType::class, [
            'label' => 'Statut',
            'choices' => $statusChoices,
            'attr' => ['class' => 'form-select']
        ]);
        
        $builder->get('status')->addModelTransformer(new CallbackTransformer(
            function (?CollectionStatus $status): ?string {
                return $status?->value;
            },
            function (?string $value): ?CollectionStatus {
                if (null === $value || '' === $value) {
                    return CollectionStatus::PENDING;
                }
                try {
                    return CollectionStatus::from($value);
                } catch (\ValueError $e) {
                    throw new TransformationFailedException(sprintf('Invalid status "%s"', $value));
                }
            }
        ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WasteCollection::class,
        ]);
    }
}
