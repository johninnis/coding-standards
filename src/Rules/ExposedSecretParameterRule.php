<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\Attributes;
use Innis\CodingStandards\Support\ClassNames;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * The closure handed to an `expose()` receives raw secret bytes whatever it names them, so its
 * parameter carries `#[SensitiveParameter]`. See ADR-0018.
 *
 * @implements Rule<MethodCall>
 */
final class ExposedSecretParameterRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return MethodCall::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if (ClassNames::isTestNamespace($scope->getNamespace() ?? '')
            || !$node->name instanceof Identifier
            || 'expose' !== $node->name->toLowerString()
            || $node->isFirstClassCallable()) {
            return [];
        }

        $handler = $node->getArgs()[0]->value ?? null;

        if (!$handler instanceof Closure && !$handler instanceof ArrowFunction) {
            return [];
        }

        $received = $handler->params[0] ?? null;

        if (null === $received || Attributes::has($received->attrGroups, 'SensitiveParameter')) {
            return [];
        }

        return [
            RuleErrorBuilder::message('The closure handed to expose() receives raw secret bytes; mark its parameter #[SensitiveParameter] or an exception\'s trace will carry them.')
                ->identifier('innis.sensitiveParameter')
                ->line($received->getStartLine())
                ->build(),
        ];
    }
}
