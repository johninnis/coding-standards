<?php

declare(strict_types=1);

namespace Acme\App\Domain\Service;

use Innis\CodingStandards\Tests\Support\PricingInterface;

abstract class AbstractPricing implements PricingInterface
{
    abstract public function price(): int;
}
