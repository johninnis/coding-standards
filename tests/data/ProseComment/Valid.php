<?php

declare(strict_types=1);

namespace Acme\App\Domain\Service;

use IteratorAggregate;
use Traversable;

/**
 * @template T of object
 *
 * @implements IteratorAggregate<int, T>
 *
 * @internal
 */
final class Shelf implements IteratorAggregate
{
    /**
     * @param list<T> $items
     */
    public function __construct(private array $items)
    {
    }

    /**
     * @return Traversable<int, T>
     */
    #[\Override]
    public function getIterator(): Traversable
    {
        // Deliberate: a generator keeps the shelf lazy — see ADR-0001
        yield from $this->items;
    }

    /** @phpstan-return list<T> */
    public function all(): array
    {
        /** @var list<T> $items */
        $items = $this->items;

        return $items; // ADR-0002
    }
}
