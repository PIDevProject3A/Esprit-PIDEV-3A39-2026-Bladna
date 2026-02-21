<?php

namespace App\Form\Forum;

use App\Entity\ForumResponse;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ForumResponseType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('content', TextareaType::class, [
                'label' => 'Your reply',
                'attr' => [
                    'rows' => 5,
                    'placeholder' => 'Write your reply (min. 3 characters)...',
                    'minlength' => 3,
                    'maxlength' => 5000,
                    'required' => true,
                    'class' => 'form-control',
                ],
            ])
            // Honeypot: leave empty (bots often fill it). Hidden in template.
            ->add('website', TextType::class, [
                'mapped' => false,
                'required' => false,
                'label' => false,
                'attr' => ['tabindex' => -1, 'autocomplete' => 'off', 'class' => 'forum-honeypot'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ForumResponse::class,
        ]);
    }
}

