<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Support;

use PhpParser\Node\Stmt\Class_;

final class TypedCollections
{
    public const string BASE = 'TypedCollection';

    public static function extendsBase(Class_ $class): bool
    {
        return null !== $class->extends && self::BASE === ClassNames::short($class->extends->toString());
    }

    public static function isConcrete(Class_ $class, string $shortName): bool
    {
        return self::BASE !== $shortName
            && (str_ends_with($shortName, 'Collection') || self::extendsBase($class));
    }
}
