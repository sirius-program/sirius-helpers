<?php

declare(strict_types=1);

namespace SiriusProgram\SiriusHelpers;

use ArrayIterator;
use Illuminate\Support\Arr;
use IteratorAggregate;
use Traversable;

/**
 * @implements IteratorAggregate<array-key, mixed>
 */
class ArrayHelpers implements IteratorAggregate
{
    private readonly array $originalArray;

    public function __construct(private array $array = [])
    {
        $this->originalArray = $array;
    }

    public function get(): array
    {
        return $this->array;
    }

    public function getOriginal(): array
    {
        return $this->originalArray;
    }

    public function toArr(): array
    {
        return Arr::wrap($this->array);
    }

    public function sortKeyByListOf(array $keys): static
    {
        $sortedArray = [];

        foreach ($keys as $key) {
            if (array_key_exists($key, $this->array)) {
                $sortedArray[$key] = $this->array[$key];
            }
        }

        $this->array = $sortedArray;

        return $this;
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->array);
    }

    public function dump(): static
    {
        if (function_exists('dump')) {
            dump($this->array);
        } else {
            var_dump($this->array);
        }

        return $this;
    }

    public function dd(): void
    {
        if (function_exists('dd')) {
            dd($this->array);
        }

        var_dump($this->array);
        exit;
    }
}
