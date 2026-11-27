<?php

declare(strict_types=1);

namespace Acme\App\Domain\Service;

/**
 * Greets people.
 */
final class Greeter
{
    // the greeting everyone gets
    private const string GREETING = 'hello';

    /**
     * @param list<string> $names the people to greet
     *
     * @return list<string>
     */
    public function greetAll(array $names): array
    {
        /* one each */
        return array_map(fn (string $name): string => self::GREETING.' '.$name, $names);
    }

    /**
     * @see Greeter::greetAll()
     */
    public function greetNobody(): string
    {
        // Deliberate: nobody still gets a greeting — see ADR-0001
        // because silence reads as an error
        return self::GREETING;
    }

    /**
     * Shouted, as ADR-0002 records.
     */
    public function shout(): string
    {
        return strtoupper(self::GREETING); # loudly
    }
}
