# A Laravel SDK for the Planning Center API built with Saloon

[![Latest Version on Packagist](https://img.shields.io/packagist/v/1stevengrant/laravel-planning-center-sdk.svg?style=flat-square)](https://packagist.org/packages/1stevengrant/laravel-planning-center-sdk)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/1stevengrant/laravel-planning-center-sdk/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/1stevengrant/laravel-planning-center-sdk/actions?query=workflow%3Arun-tests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/1stevengrant/laravel-planning-center-sdk/fix-php-code-style-issues.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/1stevengrant/laravel-planning-center-sdk/actions?query=workflow%3A"Fix+PHP+code+style+issues"+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/1stevengrant/laravel-planning-center-sdk.svg?style=flat-square)](https://packagist.org/packages/1stevengrant/laravel-planning-center-sdk)
A Laravel SDK for the [Planning Center](https://developer.planning.center/) API, built with [Saloon](https://docs.saloon.dev/).

## Installation

You can install the package via composer:

```bash
composer require 1stevengrant/laravel-planning-center-sdk
```

You can publish and run the migrations with:

```bash
php artisan vendor:publish --tag="laravel-planning-center-sdk-migrations"
php artisan migrate
```

You can publish the config file with:

```bash
php artisan vendor:publish --tag="laravel-planning-center-sdk-config"
```

This is the contents of the published config file:

```php
return [
];
```

Optionally, you can publish the views using

```bash
php artisan vendor:publish --tag="laravel-planning-center-sdk-views"
```

## Usage

```php
$planningCenterSdk = new Stevengrant\PlanningCenterSdk\PlanningCenterSdk();
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Steven Grant](https://github.com/1stevengrant)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
