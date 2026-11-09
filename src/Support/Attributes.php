<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Support;

use PhpParser\Node\AttributeGroup;

/** Pure helpers for reading a node's declared attributes by short name. */
final class Attributes
{
    /**
     * @param array<AttributeGroup> $groups
     */
    public static function has(array $groups, string $shortName): bool
    {
        $needle = strtolower($shortName);
        foreach ($groups as $group) {
            foreach ($group->attrs as $attribute) {
                if ($needle === strtolower(ClassNames::short($attribute->name->toString()))) {
                    return true;
                }
            }
        }

        return false;
    }
}
