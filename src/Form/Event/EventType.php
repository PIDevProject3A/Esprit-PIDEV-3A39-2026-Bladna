<?php

namespace App\Form;

use App\Entity\Event;
use App\Enum\EventStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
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
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
            ])
            ->add('eventDate', DateTimeType::class, [
                'label' => 'Date & Time',
                'widget' => 'single_text',
            ])
            ->add('location', TextType::class, [
                'label' => 'Location',
            ])
            ->add('budget', MoneyType::class, [
                'label' => 'Organization Budget',
                'currency' => 'TND',
                'required' => false,
            ])
            ->add('status', EnumType::class, [
                'class' => EventStatus::class,
                'label' => 'Status',
                'choice_label' => static function (EventStatus $status): string {
                    return match ($status) {
                        EventStatus::PLANNED => 'Planned',
                        EventStatus::COMPLETED => 'Completed',
                    };
                },
            ]);
        // organizer et photos sont gérés ailleurs / optionnels dans le formulaire
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}

