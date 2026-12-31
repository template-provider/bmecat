<?php

declare(strict_types = 1);

// Fails when the line coverage in a Clover report is below thresholds.json.
//
//     php tools/coverage-check.php build/clover.xml

$report = simplexml_load_file($argv[1] ?? '');
$thresholds = json_decode((string) file_get_contents(__DIR__ . '/thresholds.json'), true, 512, JSON_THROW_ON_ERROR);
$metrics = false === $report ? null : $report->project->metrics;
$statements = (int) ($metrics['statements'] ?? 0);

if (!is_array($thresholds) || !is_int($thresholds['lineCoverage'] ?? null) || 0 === $statements) {
    fwrite(STDERR, "The report or the threshold is missing, or no code was covered.\n");

    exit(2);
}

$coverage = 100 * (int) ($metrics['coveredstatements'] ?? 0) / $statements;
printf("Line coverage %.2f %%, required %d %%\n", $coverage, $thresholds['lineCoverage']);

exit($coverage < $thresholds['lineCoverage'] ? 1 : 0);
