<?php

namespace App\Form\Event;

use App\Entity\Event;
use App\Enum\EventStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EventType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Event Name',
                'required' => true,
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('eventDate', DateTimeType::class, [
                'label' => 'Date & Time',
                'required' => true,
                'widget' => 'single_text',
            ])
            ->add('location', TextType::class, [
                'label' => 'Location',
                'required' => true,
            ])
            ->add('budget', MoneyType::class, [
                'label' => 'Organization Budget',
                'currency' => 'TND',
                'required' => true,
            ])
            ->add('status', EnumType::class, [
                'class' => EventStatus::class,
                'label' => 'Status',
                'required' => true,
                'choice_label' => static function (EventStatus $status): string {
                    return match ($status) {
                        EventStatus::FREE => 'Free',
                        EventStatus::PAID => 'Paid',
                        EventStatus::PLANNED => 'Planned',
                        EventStatus::COMPLETED => 'Completed',
                    };
                },
            ])
            ->add('maxPlaces', IntegerType::class, [
                'label' => 'Number of places',
                'required' => false,
                'attr' => ['min' => 1, 'placeholder' => 'Unlimited if empty'],
            ])
            ->add('photoFiles', FileType::class, [
                'label' => 'Photos (images)',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'attr' => ['accept' => 'image/*'],
            ]);
        // organizer géré dans le contrôleur
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}

