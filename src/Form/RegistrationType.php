<?php

namespace App\Form;

use App\Entity\Registration;
use App\Enum\PaymentMethod;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('amount', MoneyType::class, [
                'label' => 'Amount (TND)',
                'currency' => 'TND',
            ])
            ->add('paymentMethod', EnumType::class, [
                'class' => PaymentMethod::class,
                'label' => 'Payment Method',
                'choice_label' => static fn (PaymentMethod $m) => $m->value,
            ])
            ->add('billingPostalCode', TextType::class, [
                'label' => 'Postal code',
                'required' => false,
                'attr' => ['placeholder' => 'Postal code'],
            ])
            ->add('cardNumber', TextType::class, [
                'label' => 'Card number',
                'mapped' => false,
                'required' => false,
                'attr' => ['placeholder' => '1234 1234 1234 1234', 'maxlength' => 19, 'autocomplete' => 'cc-number'],
            ])
            ->add('cardExpiry', TextType::class, [
                'label' => 'Expiry date',
                'mapped' => false,
                'required' => false,
                'attr' => ['placeholder' => 'MM/AA', 'maxlength' => 7, 'autocomplete' => 'cc-exp'],
            ])
            ->add('cardCvc', TextType::class, [
                'label' => 'CVC',
                'mapped' => false,
                'required' => false,
                'attr' => ['placeholder' => 'CVC', 'maxlength' => 4, 'autocomplete' => 'cc-csc'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Registration::class,
        ]);
    }
}
