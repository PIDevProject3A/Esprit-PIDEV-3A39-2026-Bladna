<?php

namespace App\Form\Authentification;

use App\Entity\RecyclingBuyer;
use App\Enum\BuyerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RecyclingBuyerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('buyerType', EnumType::class, [
                'class' => BuyerType::class,
                'choice_label' => fn(BuyerType $type) => $type->value,
                'placeholder' => 'Select buyer type',
                'expanded' => true,
            ])
            ->add('gpsLocation', TextType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => 'e.g., 36.8065, 10.1815',
                ],
            ])
            ->add('conditions', TextareaType::class, [
                'required' => false,
                'attr' => [
                    'rows' => 3,
                    'placeholder' => 'Describe your buying conditions...',
                ],
            ])
            ->add('contactPhone', TextType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => '+216 XX XXX XXX',
                ],
            ])
            ->add('contactEmail', EmailType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => 'buyer@example.com',
                ],
            ])
            ->add('website', UrlType::class, [
                'required' => false,
                'attr' => [
                    'placeholder' => 'https://www.example.com',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RecyclingBuyer::class,
        ]);
    }
}
