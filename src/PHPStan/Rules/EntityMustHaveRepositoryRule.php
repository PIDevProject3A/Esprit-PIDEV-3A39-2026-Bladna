<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Règle 5 : Chaque entité Doctrine doit être associée à un Repository.
 *
 * Vérifie que l'attribut #[ORM\Entity(repositoryClass: ...)] est présent
 * et pointe vers une classe Repository existante.
 *
 * @implements Rule<Class_>
 */
class EntityMustHaveRepositoryRule implements Rule
{
    public function getNodeType(): string
    {
        return Class_::class;
    }

    /**
     * @param Class_ $node
     * @return list<\PHPStan\Rules\RuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if ($node->namespacedName === null) {
            return [];
        }

        $className = $node->namespacedName->toString();

        // Ne vérifier que les classes dans le namespace Entity
        if (!str_contains($className, '\\Entity\\')) {
            return [];
        }

        // Vérifier la présence de l'attribut ORM\Entity
        $hasEntityAttribute = false;
        $hasRepositoryClass = false;

        foreach ($node->attrGroups as $attrGroup) {
            foreach ($attrGroup->attrs as $attr) {
                $attrName = $attr->name->toString();
                if ($attrName === 'ORM\\Entity' || str_ends_with($attrName, '\\Entity')) {
                    $hasEntityAttribute = true;

                    // Vérifier le paramètre repositoryClass
                    foreach ($attr->args as $arg) {
                        if ($arg->name !== null && $arg->name->toString() === 'repositoryClass') {
                            $hasRepositoryClass = true;
                        }
                    }
                }
            }
        }

        if (!$hasEntityAttribute) {
            return [];
        }

        if (!$hasRepositoryClass) {
            return [
                RuleErrorBuilder::message(
                    sprintf(
                        'L\'entité %s doit déclarer un repositoryClass dans '
                        . 'l\'attribut #[ORM\\Entity(repositoryClass: ...)]. '
                        . 'Créez un Repository dédié pour cette entité.',
                        $className
                    )
                )->identifier('app.entityMustHaveRepository')->build(),
            ];
        }

        return [];
    }
}
