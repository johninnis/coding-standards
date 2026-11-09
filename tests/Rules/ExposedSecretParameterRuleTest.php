<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Rules;

use Innis\CodingStandards\Rules\ExposedSecretParameterRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ExposedSecretParameterRule>
 */
final class ExposedSecretParameterRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new ExposedSecretParameterRule();
    }

    public function testFlagsAnUnmarkedClosureHandedToExpose(): void
    {
        $message = 'The closure handed to expose() receives raw secret bytes; mark its parameter #[SensitiveParameter] or an exception\'s trace will carry them.';

        $this->analyse([__DIR__.'/../data/Sensitive/Parameters.php'], [
            [$message, 25],
            [$message, 28],
        ]);
    }
}
