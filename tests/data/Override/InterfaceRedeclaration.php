<?php

declare(strict_types=1);

namespace Acme\App\Application\Port;

use Innis\CodingStandards\Tests\Support\ReaderInterface;

interface BufferedReaderInterface extends ReaderInterface
{
    public function read(): string;
}
