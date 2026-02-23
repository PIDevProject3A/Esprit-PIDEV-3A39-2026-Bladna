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
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class GpsMapType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('gpsLocation', TextType::class, [
                'label' => 'GPS Location',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Search for a place or click on the map',
                    'autocomplete' => 'off',
                ],
                'help' => 'Search by place name (e.g., "Tunis", "Sfax, Tunisia") or click on the map to select a location',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please select a location on the map or search for a place.',
                    ]),
                    new Regex([
                        'pattern' => '/^-?\d+\.?\d*,\s*-?\d+\.?\d*$/',
                        'message' => 'GPS location must be in format: latitude, longitude (e.g., 36.8065, 10.1815)',
                    ]),
                ],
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
                'placeholder' => 'Select point type...',
                'constraints' => [
                    new NotBlank([
                        'message' => 'Please select a point type.',
                    ]),
                ],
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
