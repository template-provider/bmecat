<?php

declare(strict_types = 1);

// Fails when the mutation score in the summary of Infection is below thresholds.json, or when mutants were skipped:
// Infection does not count them, so the score may be 100 % although some were never tested.
//
//     php tools/mutation-check.php build/infection.json

$summary = json_decode((string) file_get_contents($argv[1] ?? ''), true, 512, JSON_THROW_ON_ERROR);
$thresholds = json_decode((string) file_get_contents(__DIR__ . '/thresholds.json'), true, 512, JSON_THROW_ON_ERROR);
$stats = is_array($summary) ? $summary['stats'] ?? null : null;
$score = is_array($stats) ? $stats['msi'] ?? null : null;
$skipped = is_array($stats) ? $stats['skippedCount'] ?? null : null;
$required = is_array($thresholds) ? $thresholds['mutationScore'] ?? null : null;

if (!is_int($required) || !is_int($skipped) || !is_int($score) && !is_float($score)) {
    fwrite(STDERR, "The summary or the threshold is missing.\n");

    exit(2);
}

printf("Mutation score %.2f %%, required %d %%; %d mutants skipped, allowed 0\n", $score, $required, $skipped);

exit((float) $score < (float) $required || 0 < $skipped ? 1 : 0);
