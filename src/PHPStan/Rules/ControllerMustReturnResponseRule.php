<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Reflection\ClassReflection;

/**
 * Règle 3 : Les méthodes d'action des contrôleurs doivent déclarer
 * un type de retour Symfony\Component\HttpFoundation\Response (ou JsonResponse).
 *
 * Cela garantit que chaque endpoint HTTP retourne bien une réponse valide.
 *
 * @implements Rule<ClassMethod>
 */
class ControllerMustReturnResponseRule implements Rule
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

        if (!$this->isController($classReflection)) {
            return [];
        }

        // Ne vérifier que les méthodes publiques (points d'entrée HTTP)
        if (!$node->isPublic()) {
            return [];
        }

        // Ignorer le constructeur
        $methodName = $node->name->toString();
        if ($methodName === '__construct') {
            return [];
        }

        // Vérifier la présence d'un attribut Route
        if (!$this->hasRouteAttribute($node)) {
            return [];
        }

        $returnType = $node->getReturnType();
        if ($returnType === null) {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        'La méthode %s::%s() est une action de contrôleur '
                        . 'mais ne déclare pas de type de retour Response.',
                        $classReflection->getName(),
                        $methodName
                    )
                )->identifier('app.controllerMustReturnResponse')->build(),
            ];
        }

        return [];
    }

    private function isController(ClassReflection $classReflection): bool
    {
        $name = $classReflection->getName();

        return str_contains($name, '\\Controller\\');
    }

    private function hasRouteAttribute(ClassMethod $node): bool
    {
        foreach ($node->attrGroups as $attrGroup) {
            foreach ($attrGroup->attrs as $attr) {
                $attrName = $attr->name->toString();
                if ($attrName === 'Route' || str_ends_with($attrName, '\\Route')) {
                    return true;
                }
            }
        }

        return false;
    }
}
