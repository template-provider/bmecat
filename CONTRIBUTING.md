# Contributing

Bug reports and pull requests are welcome. For a bug, the smallest PHP script that shows it helps most, with invented data:
please never post a real catalog. Security problems go [another way](SECURITY.md).

1. Install PHP 8.3 or later and Composer, then run `composer install`.
2. Write a test that fails, then change the code.
3. `composer check` has to be green. `composer fix` repairs the style.
4. Add what users notice to the [changelog](CHANGELOG.md).
5. Commit as [Conventional Commits](https://www.conventionalcommits.org/), in English, with the reason in the body.

The XML has to follow BMEcat 1.2; what a single receiver wants is not enough. `OutputFormat::Version1` does not change any
more. [AGENTS.md](AGENTS.md) explains the structure of the code and the rules for it.
