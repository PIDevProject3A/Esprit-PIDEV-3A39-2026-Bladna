<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Règle 4 : Interdire les requêtes SQL brutes via query() et exec().
 *
 * L'utilisation de requêtes SQL brutes expose l'application aux
 * injections SQL. Il faut utiliser le QueryBuilder de Doctrine
 * ou les méthodes du Repository avec des paramètres préparés.
 *
 * @implements Rule<MethodCall>
 */
class NoRawSqlQueryRule implements Rule
{
    private const FORBIDDEN_METHODS = ['query', 'exec'];

    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    /**
     * @param MethodCall $node
     * @return list<\PHPStan\Rules\RuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node->name instanceof Identifier) {
            return [];
        }

        $methodName = $node->name->toString();

        if (!in_array($methodName, self::FORBIDDEN_METHODS, true)) {
            return [];
        }

        // Vérifier si l'appel est sur une connexion Doctrine (Connection)
        $callerType = $scope->getType($node->var);
        $classNames = $callerType->getObjectClassNames();

        foreach ($classNames as $className) {
            if (str_contains($className, 'Connection') || str_contains($className, 'PDO')) {
                return [
                    RuleErrorBuilder::message(
                        sprintf(
                            'L\'utilisation de %s() pour des requêtes SQL brutes est interdite. '
                            . 'Utilisez le QueryBuilder de Doctrine ou les méthodes du Repository '
                            . 'avec des paramètres préparés pour éviter les injections SQL.',
                            $methodName
                        )
                    )->identifier('app.noRawSqlQuery')->build(),
                ];
            }
        }

        return [];
    }
}
