<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Règle 7 : Les méthodes publiques des services doivent avoir un type de retour.
 *
 * Cela améliore la lisibilité, la documentation et permet à PHPStan
 * de mieux analyser le flux de données dans l'application.
 *
 * @implements Rule<ClassMethod>
 */
class ServiceMethodsMustHaveReturnTypeRule implements Rule
{
    public function getNodeType(): string
    {
        return ClassMethod::class;
    }

    /**
     * @param ClassMethod $node
     * @return list<\PHPStan\Rules\RuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        $classReflection = $scope->getClassReflection();
        if ($classReflection === null) {
            return [];
        }

        // Ne vérifier que les classes dans le namespace Service ou Security
        if (!str_contains($classReflection->getName(), '\\Service\\') && !str_contains($classReflection->getName(), '\\Security\\')) {
            return [];
        }

        // Ignorer les méthodes non publiques
        if (!$node->isPublic()) {
            return [];
        }

        $methodName = $node->name->toString();

        // Ignorer le constructeur
        if ($methodName === '__construct') {
            return [];
        }

        // Vérifier la présence d'un type de retour
        if ($node->getReturnType() !== null) {
            return [];
        }

        return [
            RuleErrorBuilder::message(
                sprintf(
                    'La méthode publique %s::%s() doit déclarer un type de retour explicite. '
                    . 'Ajoutez le type de retour pour améliorer l\'analyse statique et la documentation.',
                    $classReflection->getName(),
                    $methodName
                )
            )->identifier('app.serviceMustHaveReturnType')->build(),
        ];
    }
}
