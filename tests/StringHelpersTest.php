<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Stringable;
use SiriusProgram\SiriusHelpers\Sirius;
use Symfony\Component\Process\Process;

it('can encrypt', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('text you want to encrypt @ 123')
        ->encrypt(salt: 'sirius')
        ->get();

    expect($string)
        ->toBe('MwTMh2laUQDG09O9ZsVCv2c8pON/3IlIHf+8Dq55gkg=');
});

it('can decrypt', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('MwTMh2laUQDG09O9ZsVCv2c8pON/3IlIHf+8Dq55gkg=')
        ->decrypt(salt: 'sirius')
        ->get();

    expect($string)
        ->toBe('text you want to encrypt @ 123');
});

it('rejects a value that cannot be decrypted', function (): void {
    (new Sirius)->string('not-valid-ciphertext')->decrypt(salt: 'sirius');
})->throws(InvalidArgumentException::class, 'The given string could not be decrypted.');

it('can make url-safe string', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('MwTMh2laUQDG09O9ZsVCv2c8pON/3IlIHf+8Dq55gkg=')
        ->urlSafe()
        ->get();

    expect($string)
        ->toBe('MwTMh2laUQDG09O9ZsVCv2c8pON_3IlIHf.8Dq55gkg-');
});

it('can make url-safe string unsafe again', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('MwTMh2laUQDG09O9ZsVCv2c8pON_3IlIHf.8Dq55gkg-')
        ->urlUnsafe()
        ->get();

    expect($string)
        ->toBe('MwTMh2laUQDG09O9ZsVCv2c8pON/3IlIHf+8Dq55gkg=');
});

it('can check is the given string is part of phone number', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('081234')
        ->isPartOfPhoneNumber();

    expect($string)
        ->toBeTrue();

    $string = $sirius
        ->string('+6281234')
        ->isPartOfPhoneNumber();

    expect($string)
        ->toBeTrue();

    $string = $sirius
        ->string('+62 812-34')
        ->isPartOfPhoneNumber();

    expect($string)
        ->toBeTrue();

    $string = $sirius
        ->string('6281234')
        ->isPartOfPhoneNumber();

    expect($string)
        ->toBeTrue();

    $string = $sirius
        ->string('abc')
        ->isPartOfPhoneNumber();

    expect($string)->toBeFalse();

    $string = $sirius
        ->string('+-')
        ->isPartOfPhoneNumber();

    expect($string)
        ->toBeFalse();
});

it('can convert string to readable phone number', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('081234567890')
        ->toPhoneNumber()
        ->get();

    expect($string)
        ->toBe('+62 812-3456-7890');

    $string = $sirius
        ->string('081234567890')
        ->toPhoneNumber(zeroPrefix: true)
        ->get();

    expect($string)
        ->toBe('0812-3456-7890');

    $string = $sirius
        ->string('0577771917')
        ->toPhoneNumber(countryCode: 'JP')
        ->get();

    expect($string)
        ->toBe('+81 577-77-1917');

    $string = $sirius
        ->string('+81577771917')
        ->toPhoneNumber(zeroPrefix: true, countryCode: 'JP')
        ->get();

    expect($string)
        ->toBe('0577-77-1917');
});

it('rejects an invalid phone number', function (): void {
    (new Sirius)->string('123')->toPhoneNumber();
})->throws(InvalidArgumentException::class, 'Invalid phone number.');

it('explains how to install the optional phone number package when it is unavailable', function (string $method): void {
    $code = <<<'PHP'
require $argv[1];

try {
    (new \SiriusProgram\SiriusHelpers\StringHelpers('081234567890'))->{$argv[2]}();
} catch (\LogicException $exception) {
    fwrite(STDOUT, $exception->getMessage());

    exit(0);
}

exit(1);
PHP;

    $process = new Process([
        PHP_BINARY,
        '-r',
        $code,
        dirname(__DIR__) . '/src/StringHelpers.php',
        $method,
    ]);

    $process->mustRun();

    expect($process->getOutput())
        ->toContain('giggsey/libphonenumber-for-php')
        ->toContain('composer require giggsey/libphonenumber-for-php')
        ->toContain($method . '()');
})->with(['toPhoneNumber', 'sanitizePhoneNumber']);

it('can sanitize phone number', function (): void {
    $sirius = new Sirius;

    $string = $sirius
        ->string('+62 812-3456-7890')
        ->sanitizePhoneNumber()
        ->get();

    expect($string)
        ->toBe('+6281234567890');

    $string = $sirius
        ->string('+62 812-3456-7890')
        ->sanitizePhoneNumber(zeroPrefix: true)
        ->get();

    expect($string)
        ->toBe('081234567890');
});

it('can sanitize an invalid but recoverable phone number through the fallback', function (): void {
    Cache::forget('country-detail-ID');
    Http::fake([
        'restcountries.com/*' => Http::response([[
            'cca2' => 'ID',
            'name' => ['common' => 'Indonesia'],
            'idd'  => ['root' => '+6', 'suffixes' => ['2']],
        ]]),
    ]);

    expect((new Sirius)->string('(0812) 34')->sanitizePhoneNumber()->get())->toBe('+6281234')
        ->and((new Sirius)->string('(0812) 34')->sanitizePhoneNumber(zeroPrefix: true)->get())->toBe('081234');
});

it("can convert string into it's initials", function (): void {
    $sirius = new Sirius;

    $original = 'Sirius Helpers by Sirius Program';

    $string = $sirius
        ->string($original)
        ->toInitials()
        ->get();

    expect($string)
        ->toBe('SH');

    $string = $sirius
        ->string($original)
        ->toInitials(length: 0)
        ->get();

    expect($string)
        ->toBe('SHBSP');

    expect($sirius->string('   ')->toInitials()->get())->toBe('  ');
});

it("can be coverted into laravel's stringable instance", function (): void {
    $sirius = new Sirius;

    $str = str('this is sirius helper');

    $string = $sirius
        ->string('this is sirius helper')
        ->toStr();

    expect($string)
        ->toBeInstanceOf(Stringable::class);

    expect($string->toString())
        ->toBe($str->toString());
});

it('can chain the methods', function (): void {
    $sirius = new Sirius;

    $string = $sirius->string('this is sirius helper');
    expect($string->get())->toBe('this is sirius helper');

    $string = $string->encrypt(salt: 'sirius');
    expect($string->get())->toBe('Pz6V7+WfFiloAMYqp66K/rbgtm0Z8Op7bcKK9Dabs18=');

    $string = $string->urlSafe();
    expect($string->get())->toBe('Pz6V7.WfFiloAMYqp66K_rbgtm0Z8Op7bcKK9Dabs18-');

    $string = $string->urlUnsafe();
    expect($string->get())->toBe('Pz6V7+WfFiloAMYqp66K/rbgtm0Z8Op7bcKK9Dabs18=');

    $string = $string->decrypt(salt: 'sirius');
    expect($string->get())->toBe('this is sirius helper');
});
