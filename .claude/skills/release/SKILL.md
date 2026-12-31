---
name: release
description: Prepare a release of this library - changelog, checks, tag. Use when a version is to be released. Never pushes or publishes unless the owner asks for exactly that.
---

1. `main` is checked out and clean, CI is green.
2. Pick the version by Semantic Versioning from "Unreleased" in `CHANGELOG.md`. Dropping a PHP version, or another output for
   the same data, is a breaking change.
3. Read the README as a user: requirements, examples, limits, upgrade.
4. `composer qa` is green, and the documents are valid against the official schema, see `AGENTS.md`.
5. Rename "Unreleased" to `## x.y.z - YYYY-MM-DD`, commit as `chore: release x.y.z`.
6. Tag without a "v", like all tags here: `git tag -a x.y.z -m x.y.z`. Composer takes the version from the tag;
   `composer.json` contains none.
7. Stop and report. Push the branch and the tag, or create a release on GitHub, only when the owner asks for it.
8. After the release: empty the list in `.roave-backward-compatibility-check.xml` and set the new version in
   `tools/bc-check.sh`.
