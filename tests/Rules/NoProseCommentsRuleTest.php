<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Tests\Rules;

use Innis\CodingStandards\Rules\NoProseCommentsRule;
use Innis\CodingStandards\Support\DeliberateFence;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoProseCommentsRule>
 */
final class NoProseCommentsRuleTest extends RuleTestCase
{
    private const string COMMENT = 'Comment found; name the code so it needs none, or pin a one-line `// Deliberate: … — see ADR-NNNN` fence.';
    private const string DOCBLOCK = 'Docblock carries prose; a docblock holds only type annotations (@param, @return, @var, @template, @extends, @implements …) without descriptions — name the code so it needs none.';

    protected function getRule(): Rule
    {
        $container = self::getContainer();

        return new NoProseCommentsRule(new DeliberateFence(), $container->getByType(Lexer::class), $container->getByType(PhpDocParser::class));
    }

    public function testFlagsProseInCommentsDocblocksAndTagDescriptions(): void
    {
        $this->analyse([__DIR__.'/../data/ProseComment/HasProse.php'], [
            [self::DOCBLOCK, 7],
            [self::COMMENT, 12],
            [self::DOCBLOCK, 15],
            [self::COMMENT, 22],
            [self::DOCBLOCK, 26],
            [self::COMMENT, 32],
            [self::DOCBLOCK, 36],
            [self::COMMENT, 41],
        ]);
    }

    public function testAcceptsTypeAnnotationsAndOneLineFences(): void
    {
        $this->analyse([__DIR__.'/../data/ProseComment/Valid.php'], []);
    }
}
