<?php

namespace App\Form\Authentification;

use App\Entity\Donation;
use App\Enum\DonationType as DonationTypeEnum;
use App\Enum\TransactionStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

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
            ])
            ->add('amount', MoneyType::class, [
                'currency' => 'USD',
                'attr' => [
                    'placeholder' => '0.00',
                ],
            ])
            ->add('donationDate', DateTimeType::class, [
                'widget' => 'single_text',
                'data' => new \DateTime(),
            ])
            ->add('transactionStatus', EnumType::class, [
                'class' => TransactionStatus::class,
                'choice_label' => fn(TransactionStatus $status) => $status->value,
                'expanded' => true,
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
