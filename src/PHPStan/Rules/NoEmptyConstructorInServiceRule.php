<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Règle 6 : Interdire les constructeurs vides dans les services.
 *
 * Un constructeur vide dans un service est inutile et doit être supprimé.
 * Les services doivent déclarer leurs dépendances (injection) ou
 * ne pas avoir de constructeur du tout.
 *
 * @implements Rule<Class_>
 */
class NoEmptyConstructorInServiceRule implements Rule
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

        // Ne vérifier que les classes dans Service ou Controller
        if (!str_contains($className, '\\Service\\') && !str_contains($className, '\\Controller\\')) {
            return [];
        }

        foreach ($node->stmts as $stmt) {
            if (!$stmt instanceof \PhpParser\Node\Stmt\ClassMethod) {
                continue;
            }

            if ($stmt->name->toString() !== '__construct') {
                continue;
            }

            // Constructeur avec paramètres = injection de dépendances → OK
            if (count($stmt->params) > 0) {
                return [];
            }

            // Constructeur sans corps ou avec corps vide
            $stmts = $stmt->stmts;
            if ($stmts === null || count($stmts) === 0) {
                return [
                    RuleErrorBuilder::message(
                        sprintf(
                            'La classe %s possède un constructeur vide sans paramètre. '
                            . 'Supprimez-le ou ajoutez les dépendances nécessaires via l\'injection.',
                            $className
                        )
                    )->identifier('app.noEmptyConstructorInService')->build(),
                ];
            }
        }

        return [];
    }
}
