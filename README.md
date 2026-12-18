# jqGridPHP (fork)

Server-side PHP library for [jqGrid](https://github.com/trentmh/retrofit-jqgrid) — pagination, sorting,
search (basic + advanced), CRUD operations, Excel export, tree grid.

Fork of [littleK0i/jqGridPHP](https://github.com/littleK0i/jqGridPHP) (abandoned in 2015)
modernized for **PHP 8** and **PostgreSQL**.

## Differences from upstream

- **PHP 8 compatibility**: fixed string-offset curly braces, dynamic property deprecations
  (PHP 8.2+), `Exception` code must be int, `array_shift` by-reference notice, undefined
  array keys in examples.
- **PostgreSQL support**: examples run on PostgreSQL (DDL rewritten: `serial`, separate
  `CREATE INDEX`, FK-aware `TRUNCATE ... CASCADE`); PDO driver now normalizes DSN prefix
  (`pgsql` -> `postgresql`) so `RETURNING *` and `ILIKE` work correctly.
- **Removed dead code**: `DB/Mysql.php` (removed `mysql_*` extension), `DB/ReadRu.php`
  (CMS-specific), `Export/ExcelXml.php` (experimental, never wired into the export flow).
- **composer.json** with classmap autoloading (library keeps its own autoloader too).
- Minimum PHP version: **8.0**.

## Requirements

- PHP >= 8.0 with extensions: `pdo`, `pdo_pgsql` (or your DB driver)
- For examples: PostgreSQL (or any PDO-supported DB)

## Examples

```bash
# configure credentials (not committed)
cp examples/config.local.php.dist examples/config.local.php   # edit DSN/user/password

# create schema and fill test data
cd examples && php install.php

# run dev server
php -S 127.0.0.1:8088

# open http://127.0.0.1:8088/index.php
```

> Note: all frontend assets are vendored locally under `examples/assets/` — no external
> CDNs required. The jqGrid library is [free-jqGrid](https://github.com/free-jqgrid/jqGrid)
> v4.15.5 (MIT), a community continuation of jqGrid 4.x; jQuery 4.1.0 (EXPERIMENTAL,
> branch jquery4), jQuery UI 1.14.2,
> jQuery Form 4.3.0, highlight.js 11.9.0 and daterangepicker 3.1 (+moment) are also vendored.

Grids that need special drivers (MSSQL: `jqMssql`, Oracle: `Adapter/Oracle`) degrade with
a JSON error unless the corresponding PDO driver is installed.

## Usage (server side)

```php
require_once __DIR__ . '/php/jqGridLoader.php';

$loader = new jqGridLoader();
$loader->set('pdo_dsn', 'pgsql:dbname=mydb;host=localhost');
$loader->set('pdo_user', 'user');
$loader->set('pdo_pass', 'secret');

$loader->autorun(); // handles grid data requests (?jqgrid=<gridname>)
```

Then define a grid class (see `examples/grids/`) and render it with `$loader->render('mygrid')`.

## Upstream docs

http://jqgrid-php.net (Russian). No English docs.
