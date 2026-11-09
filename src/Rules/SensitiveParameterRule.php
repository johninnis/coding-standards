<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\Attributes;
use Innis\CodingStandards\Support\ClassNames;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Identifier;
use PhpParser\Node\Param;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * A `string` parameter whose name says it holds a secret carries `#[SensitiveParameter]`, or an
 * exception thrown beneath it writes the secret into its trace. See ADR-0018.
 *
 * @implements Rule<FunctionLike>
 */
final class SensitiveParameterRule implements Rule
{
    private const string SECRET_NAME = '/priv(ate)?_?key|sec_?key|secret|password|passphrase|^prk$|^nsec|plaintext/i';

    #[Override]
    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if (ClassNames::isTestNamespace($scope->getNamespace() ?? '')) {
            return [];
        }

        $errors = [];

        foreach ($node->getParams() as $parameter) {
            if ($this->holdsAnUnmarkedSecret($parameter) && $parameter->var instanceof Variable && is_string($parameter->var->name)) {
                $errors[] = RuleErrorBuilder::message("Parameter \${$parameter->var->name} holds a secret; mark it #[SensitiveParameter] or an exception's trace will carry it.")
                    ->identifier('innis.sensitiveParameter')
                    ->line($parameter->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    private function holdsAnUnmarkedSecret(Param $parameter): bool
    {
        return $parameter->type instanceof Identifier
            && 'string' === $parameter->type->toLowerString()
            && $parameter->var instanceof Variable
            && is_string($parameter->var->name)
            && 1 === preg_match(self::SECRET_NAME, $parameter->var->name)
            && !Attributes::has($parameter->attrGroups, 'SensitiveParameter');
    }
}
