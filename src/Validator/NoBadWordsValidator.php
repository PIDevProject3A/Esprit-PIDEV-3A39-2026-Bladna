<?php

namespace App\Validator;

use App\Service\BadWordDetector;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class NoBadWordsValidator extends ConstraintValidator
{
    public function __construct(
        private BadWordDetector $badWordDetector,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof NoBadWords) {
            throw new UnexpectedTypeException($constraint, NoBadWords::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedTypeException($value, 'string');
        }

        // Détecter les mauvais mots
        $foundWords = $this->badWordDetector->detect($value);

        if (!empty($foundWords)) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ words }}', implode(', ', $foundWords))
                ->addViolation();
        }
    }
}
