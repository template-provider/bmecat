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
composer check      # static checks and tests, before every commit; under a minute
composer qa         # also coverage, mutation tests, public API, advisories; ten minutes
composer fix        # repair what the tools can repair
```

`composer list` names the single steps. At most 3 threads. A line coverage of 100 % and a mutation score of 100 % are
required ([tools/thresholds.json](tools/thresholds.json)), and `tools/ratchet.sh` keeps them from going down.

## Structure

`src/TemplateProvider/BMEcat/`, from the bottom to the top. [deptrac.yaml](deptrac.yaml) allows no other direction:

| Path | Content |
|---|---|
| `Type/` | enums for values that the standard lists |
| `Node/` | one class per element, only data; knows nothing about XML |
| `Exception/`, `Validation/Violation.php` | what a caller gets if something is wrong |
| `Xml/NodeMapper.php` | node to `Element`: one method per node, with names and order of version 1 |
| `Xml/Schema.php` | the rules of BMEcat 1.2 as arrays: order, lengths, values; the only place for them |
| `Xml/StandardForm.php` | makes BMEcat 1.2 out of the elements, with the rules from `Schema` |
| `Xml/Element.php` | an element whose texts are safe for XML |
| `Xml/ElementWriter.php` | the only place that uses XMLWriter; checks every result |
| `Xml/TargetFile.php` | the file that appears only when it is complete |
| `Validation/Validator.php` | compares the elements in the standard form with `Schema` |
| `CatalogStream.php` | a document in pieces, one article at a time; for both classes below |
| `DocumentBuilder.php`, `CatalogWriter.php`, `NodeBuilder.php` | the entrances |

`tests/`:

| Path | Content |
|---|---|
| `Characterisation/` | compares every node and many odd values with what 1.2.0 wrote, and every method with what it had |
| `Fixtures/1.2.0/` | written by 1.2.0, never change it |
| `Fixtures/3.0.0/` | the same nodes in `OutputFormat::Version1` where a bug was fixed; every difference needs an entry in the changelog |
| `Fixtures/Standard/` | complete documents in the standard format |
| `Component/` | runs the `examples/` and compares them with `examples/expected` |
| `Unit/` | everything else; `ReadmeTest` runs the examples of the README |

A new element needs its node, its method in `NodeMapper` and its rules in `Schema`; `NodeMapperTest` finds a missing rule.

`tools/benchmark.php` measures time and memory. It is not a check.

## Code

- Strict types, PHP 8.3: no newer syntax.
- `OutputFormat::Version1` does not change any more, except for files that nobody can read.
- The library reports what is wrong with data and never drops or shortens it silently. Only empty optional elements and
  characters that XML forbids are left out.
- A new rule goes into `Schema` with the page of the specification in the commit. If the standard and a receiver differ, the
  standard decides.
- No static methods and named constructors of our own; `create()` and `fromArray()` are from version 1.
- Constructors that users call take no enum: the container of Magento cannot pass one when it is compiled.
- Comments say why, not what.

## Checking against the official schema

BMEcat 1.2 can be downloaded after registration from <https://www.bme.de/services/bmecat/>. With its XML schema in a directory outside of the
repository, a test validates the documents in `Fixtures/Standard` and `examples/expected` against it:

```bash
BMECAT_SCHEMA_DIR=/path/to/schema vendor/bin/phpunit --filter test_documents_are_valid
```

Without the variable the test is skipped. Run it whenever `Schema`, `NodeMapper`, `StandardForm` or a node changes.

## Exceptions to the rules

They stand where they apply, in `phpstan.neon.dist`, `rector.php` and `.roave-backward-compatibility-check.xml`. The last one
lists what 3.0 breaks on purpose. After the release, empty it and change the base revision in `tools/bc-check.sh`.

Tried and left out: the taint analysis of Psalm (found nothing, the library reads no input from outside), a detector for dead
code (reported only the public API) and the PHPStan rules of Ergebnis (they forbid null and inheritance, which the API has).

## Commits

Conventional Commits, English, the reason in the body. No trace of an AI session: no `Co-Authored-By`, no session link, no
"Generated with". Changes that users notice go into the [changelog](CHANGELOG.md).
