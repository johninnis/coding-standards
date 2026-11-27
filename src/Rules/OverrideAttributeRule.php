<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\Attributes;
use Innis\CodingStandards\Support\ClassNames;
use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/** @implements Rule<InClassNode> */
final class OverrideAttributeRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InClassNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $classLike = $node->getOriginalNode();
        $reflection = $node->getClassReflection();
        // A test double may be an anonymous class with no Tests segment of its own; see ADR-0017.
        $firstPartyOnly = ClassNames::isTestNamespace(ClassNames::namespace($reflection->getName()))
            || ClassNames::isTestNamespace($scope->getNamespace() ?? '');

        $errors = [];
        foreach ($classLike->getMethods() as $method) {
            $error = $this->methodError($reflection, $method, $firstPartyOnly);
            if (null !== $error) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    private function methodError(ClassReflection $class, ClassMethod $method, bool $firstPartyOnly): ?IdentifierRuleError
    {
        $name = $method->name->toString();
        if ($method->isPrivate() || '__construct' === $method->name->toLowerString()) {
            return null;
        }
        if (!$this->overridesContract($class, $name, $firstPartyOnly) || Attributes::has($method->attrGroups, 'Override')) {
            return null;
        }

        return RuleErrorBuilder::message("{$name}() implements or overrides an inherited method and must carry #[\\Override].")
            ->identifier('innis.overrideAttribute')
            ->line($method->getStartLine())
            ->build();
    }

    private function overridesContract(ClassReflection $class, string $method, bool $firstPartyOnly): bool
    {
        foreach ([...$class->getParents(), ...$class->getInterfaces()] as $ancestor) {
            if (!$ancestor->hasNativeMethod($method)) {
                continue;
            }
            if (!$firstPartyOnly || $this->isFirstParty($ancestor->getNativeMethod($method)->getDeclaringClass())) {
                return true;
            }
        }

        return false;
    }

    private function isFirstParty(ClassReflection $declaring): bool
    {
        $file = $declaring->getFileName();

        return null !== $file && !str_contains($file, '/vendor/');
    }
}
