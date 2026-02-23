<?php

namespace App\Form;

use App\Enum\WasteType;
use App\Enum\CollectionStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WasteCollectionFilterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('location', TextType::class, [
                'label' => 'Localisation',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Rechercher par localisation...'],
            ])
            ->add('wasteType', ChoiceType::class, [
                'label' => 'Type de déchet',
                'required' => false,
                'placeholder' => 'Tous les types',
                'choices' => array_combine(
                    array_map(fn (WasteType $t) => $t->getLabel(), WasteType::cases()),
                    array_map(fn (WasteType $t) => $t->value, WasteType::cases())
                ),
                'attr' => ['class' => 'form-select'],
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Statut',
                'required' => false,
                'placeholder' => 'Tous les statuts',
                'choices' => [
                    'En attente' => CollectionStatus::PENDING->value,
                    'Terminée' => CollectionStatus::COMPLETED->value,
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('search', SubmitType::class, [
                'label' => 'Rechercher',
                'attr' => ['class' => 'btn btn-primary'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'method' => 'GET',
            'csrf_protection' => false,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
