<?php

declare(strict_types=1);

use Carbon\Carbon;
use SiriusProgram\SiriusHelpers\DateTimeHelpers;
use SiriusProgram\SiriusHelpers\Sirius;

it("can be converted into php's datetime instance", function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime('2024-01-01 01:01:01')
        ->toDateTime()
        ->get();

    expect($datetime)
        ->toBeInstanceOf(DateTime::class);
});

it('rejects an invalid php datetime value', function (): void {
    (new Sirius)->dateTime('not-a-date')->toDateTime();
})->throws(InvalidArgumentException::class, 'Invalid date format.');

it("can be converted into nesbot's carbon instance", function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime('2024-01-01 01:01:01')
        ->toCarbon()
        ->get();

    expect($datetime)
        ->toBeInstanceOf(Carbon::class);
});

it('rejects an invalid carbon datetime value', function (): void {
    (new Sirius)->dateTime('2024-99-99')->toCarbon('Y-m-d');
})->throws(InvalidArgumentException::class, 'Invalid date format.');

it('can be formatted', function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime('2024-01-01 01:01:01')
        ->toDateTime()
        ->format('Y-m-d')
        ->get();

    expect($datetime)
        ->toBe('2024-01-01');
});

it('can be converted into long month', function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime(1)
        ->toLongMonth()
        ->get();

    expect($datetime)
        ->toBe('January');

    $datetime = $sirius->dateTime('2024-02-01')
        ->toLongMonth()
        ->get();

    expect($datetime)
        ->toBe('February');

    $datetime = $sirius->dateTime('2024-03-01')
        ->toDateTime('Y-m-d')
        ->toLongMonth()
        ->get();

    expect($datetime)
        ->toBe('March');

    $datetime = $sirius->dateTime('2024-04-01')
        ->toCarbon('Y-m-d')
        ->toLongMonth()
        ->get();

    expect($datetime)
        ->toBe('April');

    $datetime = $sirius->dateTime('2024-05-01 12:30:45')
        ->toLongMonth()
        ->get();

    expect($datetime)->toBe('May');
});

it('can be converted into short month', function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime(1)
        ->toShortMonth()
        ->get();

    expect($datetime)
        ->toBe('Jan');

    $datetime = $sirius->dateTime('2024-02-01')
        ->toShortMonth()
        ->get();

    expect($datetime)
        ->toBe('Feb');

    $datetime = $sirius->dateTime('2024-03-01')
        ->toDateTime('Y-m-d')
        ->toShortMonth()
        ->get();

    expect($datetime)
        ->toBe('Mar');

    $datetime = $sirius->dateTime('2024-04-01')
        ->toCarbon('Y-m-d')
        ->toShortMonth()
        ->get();

    expect($datetime)
        ->toBe('Apr');
});

it('can be converted into long day', function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime(1)
        ->toLongDay()
        ->get();

    expect($datetime)
        ->toBe('Monday');

    $datetime = $sirius->dateTime('2024-01-02')
        ->toLongDay()
        ->get();

    expect($datetime)
        ->toBe('Tuesday');

    $datetime = $sirius->dateTime('2024-01-03')
        ->toDateTime('Y-m-d')
        ->toLongDay()
        ->get();

    expect($datetime)
        ->toBe('Wednesday');

    $datetime = $sirius->dateTime('2024-01-04')
        ->toCarbon('Y-m-d')
        ->toLongDay()
        ->get();

    expect($datetime)
        ->toBe('Thursday');
});

it('can be converted into short day', function (): void {
    $sirius = new Sirius;

    $datetime = $sirius->dateTime(1)
        ->toShortDay()
        ->get();

    expect($datetime)
        ->toBe('Mon');

    $datetime = $sirius->dateTime('2024-01-02')
        ->toShortDay()
        ->get();

    expect($datetime)
        ->toBe('Tue');

    $datetime = $sirius->dateTime('2024-01-03')
        ->toDateTime('Y-m-d')
        ->toShortDay()
        ->get();

    expect($datetime)
        ->toBe('Wed');

    $datetime = $sirius->dateTime('2024-01-04')
        ->toCarbon('Y-m-d')
        ->toShortDay()
        ->get();

    expect($datetime)
        ->toBe('Thu');
});

it('can retrieve list on months', function (): void {
    $months = DateTimeHelpers::getAllMonths();

    expect($months)
        ->toBeArray();

    expect($months)
        ->toHaveCount(12);

    expect($months)
        ->toBe([
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ]);

    $months = DateTimeHelpers::getAllMonths(format: 'MMM');

    expect($months)
        ->toBe([
            1  => 'Jan',
            2  => 'Feb',
            3  => 'Mar',
            4  => 'Apr',
            5  => 'May',
            6  => 'Jun',
            7  => 'Jul',
            8  => 'Aug',
            9  => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        ]);

    $indonesianFormatter = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE);

    expect(DateTimeHelpers::getAllMonths($indonesianFormatter)[1])->toBe('Januari');
});

it('rejects an invalid month format', function (): void {
    DateTimeHelpers::getAllMonths(format: 'invalid');
})->throws(InvalidArgumentException::class);

it('can retrieve list on days', function (): void {
    $days = DateTimeHelpers::getAllDays();

    expect($days)
        ->toBeArray();

    expect($days)
        ->toHaveCount(7);

    expect($days)
        ->toBe([
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ]);

    $days = DateTimeHelpers::getAllDays(format: 'EE', startingDay: DateTimeHelpers::START_WITH_MONDAY);

    expect($days)
        ->toBe([
            1 => 'Mon',
            2 => 'Tue',
            3 => 'Wed',
            4 => 'Thu',
            5 => 'Fri',
            6 => 'Sat',
            7 => 'Sun',
        ]);

    $indonesianFormatter = new IntlDateFormatter('id_ID', IntlDateFormatter::FULL, IntlDateFormatter::NONE);

    expect(DateTimeHelpers::getAllDays($indonesianFormatter, startingDay: DateTimeHelpers::START_WITH_MONDAY)[1])->toBe('Senin');
});

it('rejects an invalid day format', function (): void {
    DateTimeHelpers::getAllDays(format: 'invalid');
})->throws(InvalidArgumentException::class);
