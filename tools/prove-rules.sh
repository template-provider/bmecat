#!/usr/bin/env bash
# Breaks every architecture rule once, in a copy of src/, and expects Deptrac to notice.
# A rule that no longer catches its violation is worse than none.
set -euo pipefail
cd "$(dirname "$0")/.."

root=$PWD
work=$(mktemp -d)
trap 'rm -rf "$work"' EXIT
failed=0

# prove <name> <namespace below TemplateProvider\BMEcat, may be empty> <class that the violation uses>
prove() {
    local name=$1 namespace="TemplateProvider\\BMEcat${2:+\\$2}" used=$3 output
    local copy="$work/$name"
    local directory="$copy/src/TemplateProvider/BMEcat/$2"
    mkdir -p "$copy"
    cp -r src deptrac.yaml "$copy/"
    printf '<?php\n\nnamespace %s;\n\nfinal class Wrong\n{\n    public function __construct(public \\%s $used) {}\n}\n' "$namespace" "$used" >"$directory/Wrong.php"

    if output=$(cd "$copy" && "$root/vendor/bin/deptrac" analyse --config-file=deptrac.yaml --no-progress --no-cache --fail-on-uncovered --report-uncovered 2>&1); then
        echo "FAIL $name: nobody noticed"
        failed=1
    elif ! grep -q 'Wrong' <<<"$output"; then
        echo "FAIL $name: Deptrac failed for another reason"
        echo "$output"
        failed=1
    else
        echo "ok   $name"
    fi
}

prove type-uses-node Type 'TemplateProvider\BMEcat\Node\Header'
prove node-uses-xml Node 'TemplateProvider\BMEcat\Xml\Element'
prove node-uses-xmlwriter Node XMLWriter
prove report-uses-node Exception 'TemplateProvider\BMEcat\Node\Header'
prove xml-uses-validation Xml 'TemplateProvider\BMEcat\Validation\Validator'
prove xml-uses-entrance Xml 'TemplateProvider\BMEcat\DocumentBuilder'
prove xml-uses-reflection Xml ReflectionClass
prove validation-uses-entrance Validation 'TemplateProvider\BMEcat\CatalogWriter'
prove validation-uses-xmlwriter Validation XMLWriter
prove entrance-uses-xmlwriter '' XMLWriter
prove unknown-package Xml 'Unknown\Vendor\Client'

exit "$failed"
