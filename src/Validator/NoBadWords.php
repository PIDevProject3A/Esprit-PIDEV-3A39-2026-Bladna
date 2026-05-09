<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute]
class NoBadWords extends Constraint
{
    public function __construct(
        public string $message = 'Le contenu contient les mots inappropriés suivants: {{ words }}. Veuillez corriger votre message.',
        array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct([], $groups, $payload);
    }
}
