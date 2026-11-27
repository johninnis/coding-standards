<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules\PortPlacement;

use Innis\CodingStandards\Support\ClassNames;
use Innis\CodingStandards\Support\Layer;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector;

/** @implements Collector<New_, string> */
final class InstantiationCollector implements Collector
{
    #[Override]
    public function getNodeType(): string
    {
        return New_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): ?string
    {
        $namespace = $scope->getNamespace() ?? '';
        if (null === Layer::of($namespace) || ClassNames::isTestNamespace($namespace)) {
            return null;
        }

        return $node->class instanceof Name ? ClassNames::short($node->class->toString()) : null;
    }
}
