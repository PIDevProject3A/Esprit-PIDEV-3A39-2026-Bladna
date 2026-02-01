<?php

namespace App\Form\Authentification;

use App\Entity\WasteCollection;
use App\Enum\CollectionStatus;
use App\Enum\WasteType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WasteCollectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('locationName', TextType::class, [
                'attr' => [
                    'placeholder' => 'e.g., City Center Park',
                ],
            ])
            ->add('wasteType', EnumType::class, [
                'class' => WasteType::class,
                'choice_label' => fn(WasteType $type) => $type->value,
                'placeholder' => 'Select waste type',
                'expanded' => true,
            ])
            ->add('quantity', NumberType::class, [
                'attr' => [
                    'placeholder' => '0.00',
                    'step' => '0.01',
                    'min' => '0',
                ],
                'html5' => true,
            ])
            ->add('collectionDate', DateTimeType::class, [
                'widget' => 'single_text',
                'data' => new \DateTime(),
            ])
            ->add('gpsLocation', TextType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => 'e.g., 36.8065, 10.1815',
                ],
            ])
            ->add('status', EnumType::class, [
                'class' => CollectionStatus::class,
                'choice_label' => fn(CollectionStatus $status) => $status->value,
                'expanded' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WasteCollection::class,
        ]);
    }
}
