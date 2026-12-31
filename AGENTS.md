# BMEcat for PHP

A small, public PHP library that writes BMEcat 1.2 catalogs. This file is for humans and agents. The [README](README.md)
says what users can expect.

## Rules

- The repository is public. No customer names, catalogs of real companies, internal hosts or credentials, also not in
  tests and commits. Test data is invented.
- The specification, the DTD and the XML schema of BMEcat are copyrighted, all rights reserved. Never commit them.
- Never weaken or skip a check to get it green. An exception stands at its one place with a reason.
- Push, tag and release only when the owner asks for it.

## Commands

```bash
composer install
composer check      # static checks and tests, before every commit; about a minute
composer qa         # also mutation tests and advisories
composer fix        # repair what the tools can repair
```

At most 2 threads.

## Structure

`src/TemplateProvider/BMEcat/`:

| Path | Content |
|---|---|
| `Node/` | one class per element, only data. The order of the properties is the order of the elements in version 1 |
| `Type/` | enums for values that the standard lists |
| `DocumentBuilder.php` | the entrance: node to XML, validation |
| `CatalogWriter.php` | the same XML, written article by article |
| `Xml/Visitor.php` | makes texts and numbers safe while they are serialized |
| `Xml/Schema.php` | the rules of BMEcat 1.2 as arrays; the only place for them |
| `Xml/Normalizer.php` | gives the XML the standard form, with the rules from `Schema` |
| `Validation/Validator.php` | compares the XML with `Schema` and reports violations |

`tests/`:

| Path | Content |
|---|---|
| `Characterisation/` | compares every node with what 1.2.0 wrote and every method with what it had |
| `Fixtures/1.2.0/` | written by 1.2.0, never change it |
| `Fixtures/3.0.0/` | the same nodes in `OutputFormat::Version1` where a bug was fixed; every file needs an entry in the changelog |
| `Fixtures/Standard/` | complete documents in the standard format |
| `Unit/` | everything else; `ReadmeTest` runs the examples of the README |

## Code

- Strict types, PHP 8.3: no newer syntax.
- `OutputFormat::Version1` does not change any more, except for files that nobody can read.
- The library reports what is wrong with data and never drops or shortens it silently. Only empty optional elements and
  characters that XML forbids are left out.
- A new rule goes into `Schema` with the page of the specification in the commit. If the standard and a receiver differ, the
  standard decides.
- Constructors take no enum: the container of Magento cannot pass one when it is compiled.
- Comments say why, not what.

## Checking against the official schema

BMEcat 1.2 can be downloaded after registration from <https://www.bme.de/services/bmecat/>. With its XML schema in a directory outside of the
repository, a test validates the documents in `Fixtures/Standard` against it:

```bash
BMECAT_SCHEMA_DIR=/path/to/schema vendor/bin/phpunit --filter SchemaTest
```

Without the variable the test is skipped. Run it whenever `Schema`, `Normalizer` or a node changes.

## Commits

Conventional Commits, English, the reason in the body. No trace of an AI session: no `Co-Authored-By`, no session link, no
"Generated with". Changes that users notice go into the [changelog](CHANGELOG.md).
