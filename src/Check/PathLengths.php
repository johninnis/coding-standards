<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Check;

final class PathLengths
{
    public const int MAX_COMPONENT_LENGTH = 95;

    /**
     * @param list<string> $paths
     *
     * @return list<string>
     */
    public static function overlong(array $paths, int $limit = self::MAX_COMPONENT_LENGTH): array
    {
        return array_values(array_filter(
            $paths,
            static fn (string $path): bool => [] !== array_filter(
                explode('/', $path),
                static fn (string $component): bool => mb_strlen($component) > $limit,
            ),
        ));
    }
}
