<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Rules;

use Innis\CodingStandards\Support\DeliberateFence;
use Override;
use PhpParser\Node;
use PHPStan\Analyser\Scope;
use PHPStan\Node\FileNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\GenericTagValueNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocChildNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTagNode;
use PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTextNode;
use PHPStan\PhpDocParser\Lexer\Lexer;
use PHPStan\PhpDocParser\Parser\PhpDocParser;
use PHPStan\PhpDocParser\Parser\TokenIterator;
use PHPStan\Rules\IdentifierRuleError;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PhpToken;

/**
 * @implements Rule<FileNode>
 */
final readonly class NoProseCommentsRule implements Rule
{
    private const array TYPE_TAGS = [
        '@param', '@return', '@var', '@throws',
        '@template', '@template-covariant', '@template-contravariant',
        '@extends', '@implements',
        '@property', '@property-read', '@property-write', '@method', '@mixin',
        '@internal',
    ];

    private const string TOOL_TAG_PATTERN = '~^@(phpstan|psalm)-~';

    public function __construct(
        private DeliberateFence $fence,
        private Lexer $lexer,
        private PhpDocParser $phpDocParser,
    ) {
    }

    #[Override]
    public function getNodeType(): string
    {
        return FileNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $source = @file_get_contents($scope->getFile());
        if (false === $source) {
            return [];
        }

        $errors = [];
        foreach (PhpToken::tokenize($source) as $token) {
            $error = match ($token->id) {
                T_COMMENT => $this->isFence($token->text) ? null : $this->error(
                    'Comment found; name the code so it needs none, or pin a one-line `// Deliberate: … — see ADR-NNNN` fence.',
                    $token->line,
                ),
                T_DOC_COMMENT => $this->isTypeAnnotation($token->text) ? null : $this->error(
                    'Docblock carries prose; a docblock holds only type annotations (@param, @return, @var, @template, @extends, @implements …) without descriptions — name the code so it needs none.',
                    $token->line,
                ),
                default => null,
            };
            if (null !== $error) {
                $errors[] = $error;
            }
        }

        return $errors;
    }

    private function isFence(string $comment): bool
    {
        return !str_contains(trim($comment), "\n") && $this->fence->marks($comment);
    }

    private function isTypeAnnotation(string $docblock): bool
    {
        $phpDoc = $this->phpDocParser->parse(new TokenIterator($this->lexer->tokenize($docblock)));

        return array_all($phpDoc->children, fn (PhpDocChildNode $child): bool => match (true) {
            $child instanceof PhpDocTextNode => '' === trim($child->text),
            $child instanceof PhpDocTagNode => $this->isTypeTag($child),
            default => false,
        });
    }

    private function isTypeTag(PhpDocTagNode $tag): bool
    {
        if (!in_array($tag->name, self::TYPE_TAGS, true) && 1 !== preg_match(self::TOOL_TAG_PATTERN, $tag->name)) {
            return false;
        }

        $value = $tag->value;

        if ($value instanceof GenericTagValueNode) {
            return '' === trim($value->value);
        }

        return !property_exists($value, 'description') || !is_string($value->description) || '' === trim($value->description);
    }

    private function error(string $message, int $line): IdentifierRuleError
    {
        return RuleErrorBuilder::message($message)
            ->identifier('innis.noProseComments')
            ->line($line)
            ->build();
    }
}
