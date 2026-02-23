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
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormError;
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
                'required' => false,
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Please select a donation type.',
                    ]),
                ],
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
                'constraints' => [
                    new Assert\NotBlank([
                        'message' => 'Please select a donation date.',
                    ]),
                ],
            ])
        ;

        // Add conditional validation on form submit
        $builder->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event) {
            $form = $event->getForm();
            $data = $event->getData();
            
            $donationType = $data->getDonationType();
            
            if ($donationType === null) {
                return; // Already handled by NotBlank constraint
            }
            
            // Validate based on donation type
            if ($donationType === DonationTypeEnum::MONEY) {
                $amount = $data->getAmount();
                if (empty($amount) || floatval($amount) <= 0) {
                    $form->get('amount')->addError(new FormError('Please enter a valid donation amount greater than 0.'));
                }
            } elseif ($donationType === DonationTypeEnum::GOODS) {
                // Validate goods fields
                if (empty($data->getGoodsType())) {
                    $form->get('goodsType')->addError(new FormError('Please enter the type of goods.'));
                } elseif (strlen($data->getGoodsType()) < 3) {
                    $form->get('goodsType')->addError(new FormError('Type of goods must be at least 3 characters.'));
                }
                
                if (empty($data->getGoodsDescription())) {
                    $form->get('goodsDescription')->addError(new FormError('Please provide a description of the goods.'));
                } elseif (strlen($data->getGoodsDescription()) < 10) {
                    $form->get('goodsDescription')->addError(new FormError('Description must be at least 10 characters.'));
                }
                
                $quantity = $data->getGoodsQuantity();
                if (empty($quantity) || $quantity < 1) {
                    $form->get('goodsQuantity')->addError(new FormError('Please enter a quantity of at least 1.'));
                }
                
                if (empty($data->getGoodsCondition())) {
                    $form->get('goodsCondition')->addError(new FormError('Please select the condition of the goods.'));
                }
            } elseif ($donationType === DonationTypeEnum::SERVICES) {
                // Validate services fields
                if (empty($data->getServiceType())) {
                    $form->get('serviceType')->addError(new FormError('Please enter the type of service.'));
                } elseif (strlen($data->getServiceType()) < 3) {
                    $form->get('serviceType')->addError(new FormError('Type of service must be at least 3 characters.'));
                }
                
                if (empty($data->getServiceDescription())) {
                    $form->get('serviceDescription')->addError(new FormError('Please provide a description of the service.'));
                } elseif (strlen($data->getServiceDescription()) < 10) {
                    $form->get('serviceDescription')->addError(new FormError('Description must be at least 10 characters.'));
                }
                
                $hours = $data->getEstimatedHours();
                if (empty($hours) || $hours < 1) {
                    $form->get('estimatedHours')->addError(new FormError('Please enter estimated hours (minimum 1).'));
                }
                
                if (empty($data->getSkills())) {
                    $form->get('skills')->addError(new FormError('Please enter your skills/expertise.'));
                } elseif (strlen($data->getSkills()) < 3) {
                    $form->get('skills')->addError(new FormError('Skills must be at least 3 characters.'));
                }
                
                if (empty($data->getAvailabilityDate())) {
                    $form->get('availabilityDate')->addError(new FormError('Please select an availability date.'));
                }
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donation::class,
        ]);
    }
}
