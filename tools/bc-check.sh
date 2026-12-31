#!/usr/bin/env bash
# Compares the public API with that of the last release. What changes on purpose stands in
# .roave-backward-compatibility-check.xml and in the upgrade notes of the README; it is emptied after a release.
#
#     tools/bc-check.sh [base revision, default 1.2.0]
set -euo pipefail
cd "$(dirname "$0")/.."

directory=build/bc
mkdir -p "$directory"

# in a project of its own, because its dependencies do not fit to those of the other tools
if [ ! -x "$directory/vendor/bin/roave-backward-compatibility-check" ]; then
    echo '{}' >"$directory/composer.json"
    composer --working-dir="$directory" --no-interaction --quiet require roave/backward-compatibility-check:8.27.0
fi

"$directory/vendor/bin/roave-backward-compatibility-check" --from="${1:-1.2.0}"
