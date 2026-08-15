# Changelog

All notable changes to `sirius-helpers` will be documented in this file.

## 1.3.0 - 2026-08-16

- Add support for Laravel 11, 12 and 13
- Add support for PHP 8.2, 8.3, 8.4 and 8.5
- Make libphonenumber-for-php dependency as optional
- Refactor some of the helpers
- ArrayHelpers:
    - Make it iterable
    - Rename toArray() to toArr() and fixed it to returns Laravel's Arr

## 1.2.0 - 2026-05-16

- Implement rector and peck configuration for code consistency
- Add support for Laravel 13
- Add new Array Helper

## 1.1.8 - 2025-07-30

- Add support for Laravel 12

## 1.1.7

- Add code and name country to getCountryDetail() helper

## 1.1.6

- Optimize the sanitizePhoneNumber() helper

## 1.1.5

- Add getCountryDetail() to Sirius static helpers
- Update dependency for testing through GitHub Action
- Optimize the sanitizePhoneNumber() helper

## 1.1.4

- Add parameter countryCode to toPhoneNumber() and sanitizePhoneNumber() methods

## 1.1.3

- Add isPartOfPhoneNumber() to StringHelpers
- Change sanitizePhoneNumber() so it can sanitize even if the given string is not a valid phone number

## 1.1.2

- Add toInitials() to StringHelpers

## 1.1.1

- Add cent converter to NumberHelpers
- Add setNullIfBlank() to Sirius

## 1.1.0

- Add country code config for phone number
- Method naming consistency
- Provide testing
- Bugfixes

## 1.0.0

- Initial release
