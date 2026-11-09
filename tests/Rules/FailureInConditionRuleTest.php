<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Rules;

use Innis\CodingStandards\Rules\FailureInConditionRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<FailureInConditionRule>
 */
final class FailureInConditionRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new FailureInConditionRule();
    }

    public function testFlagsAFailureReadAsACondition(): void
    {
        $message = 'A PaymentFailure is read as a condition, where success is its absence; compare it with null or instanceof.';

        $this->analyse([__DIR__.'/../data/FailureCondition/Conditions.php'], [
            [$message, 31],
            [$message, 34],
            [$message, 37],
            [$message, 38],
            [$message, 41],
        ]);
    }
}
