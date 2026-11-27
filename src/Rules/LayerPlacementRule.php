<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\ClassNames;
use Innis\CodingStandards\Support\DeliberateFence;
use Innis\CodingStandards\Support\Layer;
use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Class_;
use PhpParser\Node\Stmt\Enum_;
use PhpParser\Node\Stmt\Interface_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<InClassNode> */
final class LayerPlacementRule implements Rule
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
        $original = $node->getOriginalNode();
        if ($this->fence->isFenced($original)) {
            return [];
        }

        $reflection = $node->getClassReflection();
        $anonymous = $reflection->isAnonymous();

        $namespace = $anonymous ? $scope->getNamespace() : ClassNames::namespace($reflection->getName());
        if (null === $namespace || ClassNames::isTestNamespace($namespace) || null !== Layer::of($namespace)) {
            return [];
        }

        $subject = $anonymous ? 'The anonymous class' : ClassNames::short($reflection->getName());
        $remedy = $anonymous ? 'file its declaring file' : 'file it';

        $errors = [];
        foreach ($this->contracts($original) as $verb => $contracts) {
            foreach ($contracts as $contract) {
                $layer = Layer::of($contract);
                if (null === $layer) {
                    continue;
                }

                $errors[] = RuleErrorBuilder::message("{$subject} {$verb} the {$layer} contract {$contract} but sits outside the layers; only composition belongs there — {$remedy} under a layer so its dependencies are checked.")
                    ->identifier('innis.layerPlacement')
                    ->line($node->getStartLine())
                    ->build();
            }
        }

        return $errors;
    }

    /** @return array<string, list<string>> */
    private function contracts(Node $declaration): array
    {
        if ($declaration instanceof Class_) {
            return [
                'extends' => null === $declaration->extends ? [] : [$declaration->extends->toString()],
                'implements' => $this->names($declaration->implements),
            ];
        }
        if ($declaration instanceof Interface_) {
            return ['extends' => $this->names($declaration->extends)];
        }
        if ($declaration instanceof Enum_) {
            return ['implements' => $this->names($declaration->implements)];
        }

        return [];
    }

    /**
     * @param array<Node\Name> $names
     *
     * @return list<string>
     */
    private function names(array $names): array
    {
        return array_values(array_map(static fn (Node\Name $name): string => $name->toString(), $names));
    }
}
