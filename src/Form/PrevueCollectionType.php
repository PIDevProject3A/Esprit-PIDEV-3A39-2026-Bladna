<?php

namespace App\Form;

use App\Entity\PrevueCollection;
use App\Entity\WasteCollection;
use App\Enum\CollectionStatus;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Exception\TransformationFailedException;

class PrevueCollectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('typeCollection', TextType::class, [
                'label' => 'Type de Collecte',
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Recyclage Plastique']
            ])
            ->add('quantite', NumberType::class, [
                'label' => 'Quantité',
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
                'label' => 'Date Prévue',
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('wasteCollection', EntityType::class, [
                'class' => WasteCollection::class,
                'label' => 'Collecte Réelle Associée',
                'choice_label' => 'location',
                'required' => false,
                'attr' => ['class' => 'form-select'],
                'placeholder' => '-- Aucune --'
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    CollectionStatus::PENDING->getLabel() => CollectionStatus::PENDING->value,
                    CollectionStatus::IN_PROGRESS->getLabel() => CollectionStatus::IN_PROGRESS->value,
                    CollectionStatus::COMPLETED->getLabel() => CollectionStatus::COMPLETED->value,
                ],
                'attr' => ['class' => 'form-select']
            ]);

        $builder->get('statut')->addModelTransformer(new CallbackTransformer(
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
            'data_class' => PrevueCollection::class,
        ]);
    }
}
