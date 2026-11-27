<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\ClassNames;
use Innis\CodingStandards\Support\DeliberateFence;
use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<InClassNode> */
final class NoDomainRepositoryRule implements Rule
{
    public function __construct(private readonly DeliberateFence $fence)
    {
    }

    #[Override]
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        if ($this->fence->isFenced($node->getOriginalNode())) {
            return [];
        }

        $namespace = ClassNames::namespace($node->getClassReflection()->getName());
        if (ClassNames::isTestNamespace($namespace) || !ClassNames::hasSegment($namespace, 'Domain\\Repository')) {
            return [];
        }

        $name = ClassNames::short($node->getClassReflection()->getName());

        return [
            RuleErrorBuilder::message("{$name} is under Domain/Repository; a persistence store is a driven port — file its interface in Application/Port, not Domain.")
                ->identifier('innis.noDomainRepository')
                ->line($node->getStartLine())
                ->build(),
        ];
    }
}
