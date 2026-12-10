## Running Unit Tests

This library uses [phpunit](https://phpunit.de/) for automated tests.
`phpunit` is installed by default via Composer.

To run checks:

```console
$ ./vendor/bin/phpunit
```

Most unit tests for providers require large testfiles. You can download them the following way:

```console
$ ./bin/download-testfiles.sh
```

## Running Quality Checks

Install the locked development dependencies with Composer:

```console
composer install
```

The QA configuration uses Rector, EasyCodingStandard and PHPStan.

```console
composer rector
composer lint
composer analyse
composer qa
```

To apply automatic refactoring and formatting locally:

```console
composer fix
composer test
```

Review all changes before committing. Keep the public API and PHP 8.0 compatibility intact. CI runs QA on PHP 8.5 and PHPUnit on PHP 8.0 and 8.5. Tests requiring external GeoTIFF files can be skipped if the files have not been downloaded.
