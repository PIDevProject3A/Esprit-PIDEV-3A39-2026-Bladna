<?php

declare(strict_types=1);

namespace App\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Règle 2 : Interdire var_dump(), dump() et dd() dans le code source.
 *
 * Ces fonctions de débogage ne doivent jamais rester dans le code
 * déployé en production.
 *
 * @implements Rule<FuncCall>
 */
class NoDebugStatementsRule implements Rule
{
    private const FORBIDDEN_FUNCTIONS = ['var_dump', 'dump', 'dd', 'print_r'];

    public function getNodeType(): string
    {
        return FuncCall::class;
    }

    /**
     * @param FuncCall $node
     * @return list<\PHPStan\Rules\RuleError>
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (!$node->name instanceof Name) {
            return [];
        }

        $functionName = $node->name->toString();

        if (!in_array($functionName, self::FORBIDDEN_FUNCTIONS, true)) {
            return [];
        }

        return [
            RuleErrorBuilder::message(
                sprintf(
                    'L\'utilisation de %s() est interdite en production. '
                    . 'Supprimez cet appel de débogage avant de committer.',
                    $functionName
                )
            )->identifier('app.noDebugStatements')->build(),
        ];
    }
}
