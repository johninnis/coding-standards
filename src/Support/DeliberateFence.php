<?php

declare(strict_types=1);

namespace Innis\CodingStandards\Support;

use PhpParser\Node;

final class DeliberateFence
{
    public function isFenced(Node ...$nodes): bool
    {
        foreach ($nodes as $node) {
            foreach ($node->getComments() as $comment) {
                if ($this->marks($comment->getText())) {
                    return true;
                }
            }
        }

        return false;
    }

    public function marks(string $text): bool
    {
        return 1 === preg_match('~//\s*Deliberate:~', $text) || 1 === preg_match('~ADR-\d{4}~', $text);
    }
}
