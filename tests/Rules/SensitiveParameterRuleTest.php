<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Rules;

use Innis\CodingStandards\Rules\SensitiveParameterRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<SensitiveParameterRule>
 */
final class SensitiveParameterRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new SensitiveParameterRule();
    }

    public function testFlagsOnlyAnUnmarkedStringNamedAsASecret(): void
    {
        $this->analyse([__DIR__.'/../data/Sensitive/Parameters.php'], [
            ['Parameter $privkeyBytes holds a secret; mark it #[SensitiveParameter] or an exception\'s trace will carry it.', 11],
            ['Parameter $password holds a secret; mark it #[SensitiveParameter] or an exception\'s trace will carry it.', 11],
            ['Parameter $prk holds a secret; mark it #[SensitiveParameter] or an exception\'s trace will carry it.', 11],
            ['Parameter $plaintext holds a secret; mark it #[SensitiveParameter] or an exception\'s trace will carry it.', 11],
        ]);
    }
}
