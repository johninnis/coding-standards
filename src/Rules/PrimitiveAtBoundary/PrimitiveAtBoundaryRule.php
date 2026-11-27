<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules\PrimitiveAtBoundary;

use Innis\CodingStandards\Support\ClassNames;
use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\CollectedDataNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<CollectedDataNode> */
final class PrimitiveAtBoundaryRule implements Rule
{
    private const int MIN_CONCEPT_LENGTH = 5;

    private const array COMMON_WORDS = [
        'message', 'content', 'value', 'values', 'data', 'name', 'type', 'text', 'body', 'payload',
        'result', 'response', 'request', 'item', 'element', 'field', 'entry', 'record', 'state',
        'status', 'reason', 'error', 'label', 'title', 'description', 'address', 'input', 'output',
    ];

    #[Override]
    public function getNodeType(): string
    {
        return CollectedDataNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $concepts = $this->concepts($node);
        if ([] === $concepts) {
            return [];
        }

        $errors = [];
        foreach ($node->get(PrimitiveUsageCollector::class) as $file => $classUsages) {
            foreach ($classUsages as $usages) {
                foreach ($usages as $usage) {
                    $concept = $concepts[$usage['key']] ?? null;
                    if (null === $concept || $usage['key'] === $usage['enclosing']) {
                        continue;
                    }
                    $errors[] = RuleErrorBuilder::message("{$usage['where']} is a primitive named for the {$concept} value object; parse it to {$concept} at the boundary and thread the value object through.")
                        ->identifier('innis.primitiveAtBoundary')
                        ->file($file)
                        ->line($usage['line'])
                        ->build();
                }
            }
        }

        return $errors;
    }

    /** @return array<string, string> */
    private function concepts(CollectedDataNode $node): array
    {
        $concepts = [];
        foreach ($node->get(ValueObjectConceptCollector::class) as $names) {
            foreach ($names as $name) {
                $key = ClassNames::conceptKey($name);
                if (strlen($key) >= self::MIN_CONCEPT_LENGTH && !in_array($key, self::COMMON_WORDS, true)) {
                    $concepts[$key] = $name;
                }
            }
        }

        return $concepts;
    }
}
