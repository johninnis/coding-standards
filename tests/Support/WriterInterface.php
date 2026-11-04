<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Support;

interface WriterInterface
{
    public function write(string $text): void;
}
