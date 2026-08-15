<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use SiriusProgram\SiriusHelpers\Sirius;

it('can calculate distance in meters', function (): void {
    $distance = Sirius::calculateDistanceInMeters(-7.3197956, 112.765537, -7.3231706, 112.7578611);

    expect($distance)->toBe(926.0155020636498);
});

it('can set null if blank', function (): void {
    $data = Sirius::setNullIfBlank(null);

    expect($data)->toBeNull();

    $data = Sirius::setNullIfBlank(0);

    expect($data)->toBeNull();

    $data = Sirius::setNullIfBlank('');

    expect($data)->toBeNull();

    $data = Sirius::setNullIfBlank([]);

    expect($data)->toBeNull();

    $data = Sirius::setNullIfBlank([0, 1, '', 2, null, 3, []]);

    expect($data)->toBe([null, 1, null, 2, null, 3, null]);

    $data = Sirius::setNullIfBlank([0, 1, '', 2, null, 3, []], keepZero: true, keepEmptyArray: true, keepEmptyString: true);

    expect($data)->toBe([0, 1, '', 2, null, 3, []]);
});

it('can can get a country detail', function (): void {
    Cache::forget('country-detail-ID');
    Http::fake([
        'restcountries.com/*' => Http::response([[
            'cca2' => 'ID',
            'name' => ['common' => 'Indonesia'],
            'idd'  => ['root' => '+6', 'suffixes' => ['2']],
        ]]),
    ]);

    $detail = Sirius::getCountryDetail('ID');

    expect($detail)->toBe(['code' => 'ID', 'name' => 'Indonesia', 'dailingCode' => '+62']);

    Http::assertSentCount(1);
});

it('throws when country detail cannot be retrieved', function (): void {
    Cache::forget('country-detail-XX');
    Http::fake(['restcountries.com/*' => Http::response([], 404)]);

    Sirius::getCountryDetail('XX');
})->throws(Exception::class, 'failed to get the country detail');
