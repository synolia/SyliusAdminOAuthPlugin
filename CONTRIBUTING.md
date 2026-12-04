## Installation

From the plugin root directory, run the following commands:

```bash
$ make install    # optionally: make install SYLIUS_VERSION=2.3.0 SYMFONY_VERSION=8.1
```

It installs the plugin with the [Sylius Test Application](https://github.com/Sylius/TestApplication):
Composer dependencies, frontend assets, database (migrations and fixtures, `test` environment by default).

The frontend assets of the test application are built with Yarn 1 (classic): Yarn 2+ is not supported.

Without `make`, run `composer install`, then `composer test-application:install`
(database and frontend assets, in the `dev` environment unless `APP_ENV` is set, e.g. `APP_ENV=test composer test-application:install`).

:information_source: Configure your database credentials and your OAuth client credentials
(`SYNOLIA_ADMIN_OAUTH_*`) in `tests/TestApplication/.env.local` and/or `tests/TestApplication/.env.test.local`.

Now you can code and commit.
A hook on pre-commit will launch GrumPHP to validate your code.

:information_source: To reset (drop database and delete files) the test environment:
```bash
$ make reset
```

## Usage

### Running code analyse and tests

- GrumPHP (see configuration [grumphp.yml](grumphp.yml).)

  GrumPHP is executed by the Git pre-commit hook, but you can launch it manually with:

  ```bash
  $ make grumphp
  ```

- PHPUnit

  ```bash
  $ make phpunit
  ```

### Opening Sylius with your plugin

```bash
$ make serve      # Symfony local web server on the test application
```
