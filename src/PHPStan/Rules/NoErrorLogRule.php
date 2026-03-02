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
 * Règle 1 : Interdire l'utilisation de error_log() dans le code source.
 *
 * Les messages d'erreur doivent passer par le Logger Symfony (Monolog)
 * pour garantir un suivi centralisé et configurable des logs.
 *
 * @implements Rule<FuncCall>
 */
class NoErrorLogRule implements Rule
{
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

        if ($node->name->toString() !== 'error_log') {
            return [];
        }

        return [
            RuleErrorBuilder::message(
                'L\'utilisation de error_log() est interdite. '
                . 'Utilisez le service LoggerInterface de Symfony (Monolog) à la place.'
            )->identifier('app.noErrorLog')->build(),
        ];
    }
}
