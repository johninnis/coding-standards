<?php

declare(strict_types=1);

namespace Acme\Secrets\Infrastructure;

use SensitiveParameter;

final class Parameters
{
    public function unmarked(string $privkeyBytes, string $password, string $prk, string $plaintext): void
    {
    }

    public function marked(#[SensitiveParameter] string $privateKey, #[SensitiveParameter] string $secret): void
    {
    }

    public function neitherSecretNorString(string $message, int $secretCount, string $keysetId): void
    {
    }

    public function exposes(Holder $holder): void
    {
        $holder->expose(static function (string $bytes): int {
            return strlen($bytes);
        });
        $holder->expose(static fn (string $key): int => strlen($key));
        $holder->expose(static fn (#[SensitiveParameter] string $bytes): int => strlen($bytes));
        $holder->expose(strlen(...));
        $holder->other(static fn (string $bytes): int => strlen($bytes));
    }
}

final class Holder
{
    public function expose(callable $handler): void
    {
    }

    public function other(callable $handler): void
    {
    }
}
