<?php

namespace App\Form\Authentification;

use App\Entity\GpsMap;
use App\Enum\PointType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GpsMapType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gpsLocation', TextType::class, [
                'label' => 'GPS Location',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'e.g., 36.7372, 3.0865 or use map below',
                    'pattern' => '^-?\d+\.?\d*,\s*-?\d+\.?\d*$',
                ],
                'help' => 'Enter coordinates as: latitude, longitude (e.g., 36.7372, 3.0865)'
            ])
            ->add('pointType', ChoiceType::class, [
                'label' => 'Point Type',
                'choices' => [
                    'Recycling Buyer' => PointType::RECYCLING_BUYER,
                    'Event Location' => PointType::EVENT,
                    'Collector Point' => PointType::COLLECTOR,
                ],
                'attr' => [
                    'class' => 'form-select',
                ],
                'placeholder' => 'Select point type...'
            ])
            ->add('distance', NumberType::class, [
                'label' => 'Distance (km)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Distance from your location',
                    'min' => '0',
                    'step' => '0.01',
                ],
                'help' => 'Distance will be auto-calculated if you use the map'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GpsMap::class,
        ]);
    }
}
