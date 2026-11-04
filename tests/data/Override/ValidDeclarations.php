<?php

declare(strict_types=1);

namespace Acme\App\Application\Port;

use Innis\CodingStandards\Tests\Support\WriterInterface;

interface FlushingWriterInterface extends WriterInterface
{
    #[\Override]
    public function write(string $text): void;

    public function flush(): void;
}

abstract class AbstractWriter implements WriterInterface
{
    #[\Override]
    abstract public function write(string $text): void;

    abstract public function close(): void;
}
