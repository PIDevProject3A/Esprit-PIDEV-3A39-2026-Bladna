<?php

namespace App\Form\Authentification;

use App\Entity\Donation;
use App\Enum\DonationType as DonationTypeEnum;
use App\Enum\TransactionStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class DonationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('donationType', EnumType::class, [
                'class' => DonationTypeEnum::class,
                'choice_label' => fn(DonationTypeEnum $type) => $type->value,
                'placeholder' => 'Select donation type',
                'expanded' => true,
                'required' => true,
            ])
            
            // Money donation fields
            ->add('amount', MoneyType::class, [
                'currency' => 'USD',
                'attr' => [
                    'placeholder' => '0.00',
                    'class' => 'donation-field money-field',
                ],
                'required' => false,
            ])
            
            // Goods donation fields
            ->add('goodsType', TextType::class, [
                'attr' => [
                    'placeholder' => 'e.g., Clothing, Electronics, Furniture',
                    'class' => 'donation-field goods-field',
                ],
                'required' => false,
                'label' => 'Type of Goods',
            ])
            ->add('goodsDescription', TextareaType::class, [
                'attr' => [
                    'placeholder' => 'Describe the items you want to donate...',
                    'rows' => 4,
                    'class' => 'donation-field goods-field',
                ],
                'required' => false,
                'label' => 'Description',
            ])
            ->add('goodsQuantity', IntegerType::class, [
                'attr' => [
                    'placeholder' => '1',
                    'min' => 1,
                    'class' => 'donation-field goods-field',
                ],
                'required' => false,
                'label' => 'Quantity',
            ])
            ->add('goodsCondition', ChoiceType::class, [
                'choices' => [
                    'New' => 'New',
                    'Like New' => 'Like New',
                    'Good' => 'Good',
                    'Fair' => 'Fair',
                    'Used' => 'Used',
                ],
                'attr' => [
                    'class' => 'donation-field goods-field',
                ],
                'placeholder' => 'Select condition',
                'required' => false,
                'label' => 'Condition',
            ])
            ->add('estimatedValue', MoneyType::class, [
                'currency' => 'USD',
                'attr' => [
                    'placeholder' => 'Estimated value',
                    'class' => 'donation-field goods-field',
                ],
                'required' => false,
                'label' => 'Estimated Value',
            ])
            
            // Services donation fields
            ->add('serviceType', TextType::class, [
                'attr' => [
                    'placeholder' => 'e.g., Environmental Consulting, Teaching, Transportation',
                    'class' => 'donation-field services-field',
                ],
                'required' => false,
                'label' => 'Type of Service',
            ])
            ->add('serviceDescription', TextareaType::class, [
                'attr' => [
                    'placeholder' => 'Describe the service you can provide...',
                    'rows' => 4,
                    'class' => 'donation-field services-field',
                ],
                'required' => false,
                'label' => 'Service Description',
            ])
            ->add('estimatedHours', IntegerType::class, [
                'attr' => [
                    'placeholder' => 'Number of hours',
                    'min' => 1,
                    'class' => 'donation-field services-field',
                ],
                'required' => false,
                'label' => 'Estimated Hours',
            ])
            ->add('skills', TextType::class, [
                'attr' => [
                    'placeholder' => 'e.g., Project Management, Teaching, Data Analysis',
                    'class' => 'donation-field services-field',
                ],
                'required' => false,
                'label' => 'Skills/Expertise',
            ])
            ->add('availabilityDate', DateType::class, [
                'widget' => 'single_text',
                'attr' => [
                    'class' => 'donation-field services-field',
                ],
                'required' => false,
                'label' => 'Available From',
            ])
            
            ->add('donationDate', DateTimeType::class, [
                'widget' => 'single_text',
                'data' => new \DateTime(),
                'label' => 'Donation Date',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donation::class,
        ]);
    }
}
