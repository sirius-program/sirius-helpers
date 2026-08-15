<?php

declare(strict_types=1);

use SiriusProgram\SiriusHelpers\ArrayHelpers;
use SiriusProgram\SiriusHelpers\Sirius;

it('can sort and filter keys using the given list', function (): void {
    $array = [
        'name'    => 'Fathul Husnan',
        'ignored' => true,
        'phone'   => '+62 812 3456 7890',
        'email'   => 'fathulhusnan@example.com',
    ];

    $helper = (new Sirius)->array($array)->sortKeyByListOf(['email', 'unknown', 'name', 'phone', 'email']);

    expect($helper->get())
        ->toBe([
            'email' => 'fathulhusnan@example.com',
            'name'  => 'Fathul Husnan',
            'phone' => '+62 812 3456 7890',
        ])
        ->and($helper->getOriginal())->toBe($array);
});

it('returns an empty result when sorting with an empty key list', function (): void {
    $helper = new ArrayHelpers(['name' => 'Fathul']);

    expect($helper->sortKeyByListOf([])->get())->toBe([]);
});

it('can return its current value through laravel Arr', function (): void {
    $array = ['nested' => ['value' => 1]];

    expect((new ArrayHelpers($array))->toArr())
        ->toBeArray()
        ->toBe($array)
        ->not->toBeInstanceOf(ArrayHelpers::class);
});

it('is iterable and preserves keys from its current transformed value', function (): void {
    $helper = (new ArrayHelpers(['a' => 1, 'b' => 2, 'c' => 3]))
        ->sortKeyByListOf(['c', 'a']);

    expect(is_iterable($helper))->toBeTrue()
        ->and(iterator_to_array($helper))->toBe(['c' => 3, 'a' => 1]);
});

it('can iterate an empty array', function (): void {
    expect(iterator_to_array(new ArrayHelpers))->toBe([]);
});

it('uses an empty array when the sirius value is not an array', function (): void {
    expect(sirius()->array()->toArr())->toBe([])
        ->and(sirius('not-an-array')->array()->toArr())->toBe([]);
});
