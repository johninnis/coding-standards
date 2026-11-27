<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Rules;

use Innis\CodingStandards\Rules\PortPlacement\InstantiationCollector;
use Innis\CodingStandards\Rules\PortPlacement\PortInterfaceCollector;
use Innis\CodingStandards\Rules\PortPlacement\PortPlacementRule;
use Innis\CodingStandards\Rules\PortPlacement\ServiceImplementorCollector;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<PortPlacementRule>
 */
final class PortPlacementRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new PortPlacementRule();
    }

    #[Override]
    protected function getCollectors(): array
    {
        return [
            new InstantiationCollector(),
            new ServiceImplementorCollector(),
            new PortInterfaceCollector(),
        ];
    }

    public function testFlagsSelfConstructedServiceBehindPort(): void
    {
        $this->analyse([
            __DIR__.'/../data/Port/GreeterInterface.php',
            __DIR__.'/../data/Port/Greeter.php',
            __DIR__.'/../data/Port/Consumer.php',
        ], [
            [
                "GreeterInterface is in Application/Port, but its implementation Greeter is an Application/Service class the package constructs itself; an internal collaborator's interface belongs in Application/Service, not Port.",
                7,
            ],
        ]);
    }

    public function testAcceptsPortNeverConstructedByPackage(): void
    {
        $this->analyse([
            __DIR__.'/../data/PortClean/LoggerInterface.php',
            __DIR__.'/../data/PortClean/FileLogger.php',
        ], []);
    }

    public function testStillFlagsAFencedPort(): void
    {
        $this->analyse([
            __DIR__.'/../data/PortFenced/FencedGreeterInterface.php',
            __DIR__.'/../data/PortFenced/FencedGreeter.php',
            __DIR__.'/../data/PortFenced/FencedConsumer.php',
        ], [
            [
                "FencedGreeterInterface is in Application/Port, but its implementation FencedGreeter is an Application/Service class the package constructs itself; an internal collaborator's interface belongs in Application/Service, not Port.",
                8,
            ],
        ]);
    }

    public function testAcceptsPortConstructedOnlyByHostWiring(): void
    {
        $this->analyse([
            __DIR__.'/../data/Port/GreeterInterface.php',
            __DIR__.'/../data/Port/Greeter.php',
            __DIR__.'/../data/Port/HostWiring.php',
        ], []);
    }
}
