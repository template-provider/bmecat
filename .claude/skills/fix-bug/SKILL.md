---
name: fix-bug
description: Fix wrong behaviour of this library, starting with a failing test. Use for a bug report, a catalog that a receiver refuses, or a failure found on the way.
---

`AGENTS.md` holds the rules. This is the order of work.

1. Reproduce it with invented data in a test and see it fail for the expected reason. Never copy a real catalog.
2. Decide what is right with the specification of BMEcat 1.2, not with one receiver. Data that the library was given wrong
   is not a bug: `validate()` should report it.
3. Find the cause and look for the same mistake in the other nodes.
4. Fix it with the smallest change. Rules of the standard belong into `Xml/Schema.php`.
5. Does the output of `OutputFormat::Version1` change? Only allowed if the old output was unusable. Then the new one goes
   into `tests/Fixtures/3.0.0`.
6. `composer check` is green, and the documents are valid against the official schema.
7. Add it to `CHANGELOG.md`, commit as `fix: …` with the cause in the body.
