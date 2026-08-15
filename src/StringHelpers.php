<?php

declare(strict_types=1);

namespace SiriusProgram\SiriusHelpers;

use libphonenumber\PhoneNumber;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

class StringHelpers implements \Stringable
{
    protected PhoneNumber $phoneNumber;

    public function __construct(private string $string = '')
    {
        //
    }

    public function __toString(): string
    {
        return $this->get();
    }

    // Getter

    public function get(): string
    {
        return $this->string;
    }

    public function toString(): string
    {
        return $this->get();
    }

    // Transformation

    public function of(string $string): static
    {
        $this->string = $string;

        return $this;
    }

    public function toStr(): \Illuminate\Support\Stringable
    {
        return str($this->string);
    }

    public function encrypt(?string $salt = null): static
    {
        $salt ??= config('app.key');
        $method = 'aes-256-cbc';
        $key = substr(hash('sha256', (string) $salt, true), 0, 32);
        $iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);

        $this->string = base64_encode(openssl_encrypt($this->string, $method, $key, OPENSSL_RAW_DATA, $iv));

        return $this;
    }

    public function decrypt(?string $salt = null): static
    {
        $salt ??= config('app.key');
        $method = 'aes-256-cbc';
        $key = substr(hash('sha256', (string) $salt, true), 0, 32);
        $iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);

        $encrypted = base64_decode($this->string, true);
        $decrypted = $encrypted === false ? false : openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv);

        if (in_array($decrypted, ['', '0', false], true)) {
            $encrypted = base64_decode(strtr($this->string, '._-', '+/='), true);
            $decrypted = $encrypted === false ? false : openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv);
        }

        if ($decrypted === false) {
            throw new \InvalidArgumentException('The given string could not be decrypted.', 500);
        }

        $this->string = $decrypted;

        return $this;
    }

    public function urlSafe(): static
    {
        $this->string = strtr($this->string, '+/=', '._-');

        return $this;
    }

    public function urlUnsafe(): static
    {
        $this->string = strtr($this->string, '._-', '+/=');

        return $this;
    }

    public function isPartOfPhoneNumber(): bool
    {
        $string = str($this->string)->remove('(')->remove(')')->remove('+')->remove('-')->remove(' ')->toString();

        return (bool) preg_match('/^\d{2,}$/', $string);
    }

    public function toPhoneNumber(bool $zeroPrefix = false, ?string $countryCode = null): static
    {
        $this->ensureLibPhoneNumberIsInstalled(__FUNCTION__);

        $formatter = PhoneNumberUtil::getInstance();

        $countryCode ??= config('sirius-helpers.country_code');

        $this->phoneNumber = $formatter->parse($this->string, $countryCode);

        if (!$formatter->isValidNumber($this->phoneNumber)) {
            throw new \InvalidArgumentException('Invalid phone number.', 500);
        }

        $this->string = $formatter->format($this->phoneNumber, $zeroPrefix ? PhoneNumberFormat::NATIONAL : PhoneNumberFormat::INTERNATIONAL);

        return $this;
    }

    public function sanitizePhoneNumber(bool $zeroPrefix = false, ?string $countryCode = null): static
    {
        $this->ensureLibPhoneNumberIsInstalled(__FUNCTION__);

        $countryCode ??= config('sirius-helpers.country_code');

        try {
            if (empty($this->phoneNumber)) {
                $formatter = PhoneNumberUtil::getInstance();
                $this->phoneNumber = $formatter->parse($this->string, $countryCode);

                if (!$formatter->isValidNumber($this->phoneNumber)) {
                    throw new \InvalidArgumentException('Invalid phone number.', 500);
                }
            }

            $this->string = $this->phoneNumber->getNationalNumber();
            $this->string = $zeroPrefix ? ('0' . $this->string) : ('+' . $this->phoneNumber->getCountryCode() . $this->string);
        } catch (\Throwable) {
            $dailingCode = ltrim((string) Sirius::getCountryDetail($countryCode)['dailingCode'], '+');
            $digits = preg_replace('/\D+/', '', $this->string) ?? '';

            if (str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            }

            if (str_starts_with($digits, $dailingCode)) {
                $digits = substr($digits, strlen($dailingCode));
            }

            $this->string = ($zeroPrefix ? '0' : '+' . $dailingCode) . $digits;
        }

        return $this;
    }

    private function ensureLibPhoneNumberIsInstalled(string $method): void
    {
        if (!class_exists(PhoneNumberUtil::class)) {
            throw new \LogicException(sprintf(
                'The giggsey/libphonenumber-for-php package is required to use %s(). Install it with "composer require giggsey/libphonenumber-for-php".',
                $method,
            ));
        }
    }

    /**
     * @param  int  $length  default '2', set to 0 to return all initials
     */
    public function toInitials(int $length = 2): static
    {
        $words = preg_split('/\s+/', trim($this->string), $length > 0 ? $length : -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $initials = '';

        foreach ($words as $word) {
            $initials .= $word[0];
        }

        if ($length > 0 && strlen($initials) < $length) {
            $initials = str_pad($initials, $length, ' ');
        }

        $this->string = strtoupper($initials);

        return $this;
    }

    public function dump(): static
    {
        if (function_exists('dump')) {
            dump($this->string);
        } else {
            var_dump($this->string);
        }

        return $this;
    }

    public function dd(): void
    {
        if (function_exists('dd')) {
            dd($this->string);
        }

        var_dump($this->string);
        exit;
    }
}
