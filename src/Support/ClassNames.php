<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Support;

final class ClassNames
{
    public static function short(string $fullyQualifiedName): string
    {
        $parts = explode('\\', ltrim($fullyQualifiedName, '\\'));

        return end($parts) ?: $fullyQualifiedName;
    }

    public static function namespace(string $fullyQualifiedName): string
    {
        $name = ltrim($fullyQualifiedName, '\\');
        $position = strrpos($name, '\\');

        return false === $position ? '' : substr($name, 0, $position);
    }

    public static function isTestNamespace(string $namespace): bool
    {
        return in_array('Tests', explode('\\', $namespace), true);
    }

    public static function hasSegment(string $namespace, string $segmentPath): bool
    {
        return 1 === preg_match('~(^|\\\\)'.preg_quote($segmentPath, '~').'($|\\\\)~', $namespace);
    }

    public static function conceptKey(string $name): string
    {
        return str_replace('_', '', strtolower(ltrim($name, '$')));
    }
}
