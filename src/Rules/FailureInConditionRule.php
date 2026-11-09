<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\ClassNames;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\BinaryOp\BooleanAnd;
use PhpParser\Node\Expr\BinaryOp\BooleanOr;
use PhpParser\Node\Expr\BinaryOp\LogicalAnd;
use PhpParser\Node\Expr\BinaryOp\LogicalOr;
use PhpParser\Node\Expr\BinaryOp\LogicalXor;
use PhpParser\Node\Expr\BooleanNot;
use PhpParser\Node\Expr\Ternary;
use PhpParser\Node\Stmt\Do_;
use PhpParser\Node\Stmt\ElseIf_;
use PhpParser\Node\Stmt\If_;
use PhpParser\Node\Stmt\While_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Type;
use PHPStan\Type\TypeUtils;

/**
 * A returned `*Failure` is truthy and its absence is success, so a value that may be one is never
 * read as a condition: `if ($verifier->verify(...))` would accept exactly the failures. See ADR-0019.
 *
 * @implements Rule<Node>
 */
final class FailureInConditionRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return Node::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if (ClassNames::isTestNamespace($scope->getNamespace() ?? '')) {
            return [];
        }

        $errors = [];

        foreach ($this->conditionsOf($node) as $condition) {
            $failure = $this->failureClassOf($condition, $scope);

            if (null !== $failure) {
                $errors[] = RuleErrorBuilder::message("A {$failure} is read as a condition, where success is its absence; compare it with null or instanceof.")
                    ->identifier('innis.failureInCondition')
                    ->line($condition->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    /**
     * @return list<Expr>
     */
    private function conditionsOf(Node $node): array
    {
        return match (true) {
            $node instanceof If_, $node instanceof ElseIf_, $node instanceof While_, $node instanceof Do_, $node instanceof Ternary => [$node->cond],
            $node instanceof BooleanNot => [$node->expr],
            $node instanceof BooleanAnd, $node instanceof BooleanOr, $node instanceof LogicalAnd, $node instanceof LogicalOr, $node instanceof LogicalXor => [$node->left, $node->right],
            default => [],
        };
    }

    private function failureClassOf(Expr $condition, Scope $scope): ?string
    {
        $classNames = array_merge(...array_map(
            static fn (Type $member): array => $member->getObjectClassNames(),
            TypeUtils::flattenTypes($scope->getType($condition)),
        ));
        $failure = array_find($classNames, static fn (string $className): bool => str_ends_with($className, 'Failure'));

        return null === $failure ? null : ClassNames::short($failure);
    }
}
