<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules\CollectionOverArray;

use Innis\CodingStandards\Support\ClassNames;
use Innis\CodingStandards\Support\TypedCollections;
use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Collectors\Collector;
use PHPStan\Node\InClassNode;

/** @implements Collector<InClassNode, string> */
final class CollectionElementCollector implements Collector
{
    #[Override]
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): ?string
    {
        if (!$node->getOriginalNode() instanceof Class_) {
            return null;
        }

        $fqcn = $node->getClassReflection()->getName();
        if (ClassNames::isTestNamespace(ClassNames::namespace($fqcn))) {
            return null;
        }

        $shortName = ClassNames::short($fqcn);
        if (TypedCollections::BASE === $shortName || !str_ends_with($shortName, 'Collection')) {
            return null;
        }

        return substr($shortName, 0, -strlen('Collection'));
    }
}
