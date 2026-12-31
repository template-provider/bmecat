<?php

declare(strict_types = 1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\CodeQuality\Rector\Class_\PreferPHPUnitSelfCallRector;
use Rector\PHPUnit\CodeQuality\Rector\Class_\PreferPHPUnitThisCallRector;

// the library supports PHP 8.3 and later: no syntax from newer versions
return RectorConfig::configure()
    ->withParallel(maxNumberOfProcess: 2)
    ->withPaths([__DIR__ . '/examples', __DIR__ . '/src', __DIR__ . '/tests', __DIR__ . '/tools'])
    ->withPhpSets(php83: true)
    ->withComposerBased(phpunit: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        codingStyle: true,
        typeDeclarations: true,
        privatization: true,
        phpunitCodeQuality: true,
    )
    ->withRules([PreferPHPUnitSelfCallRector::class])
    ->withSkip([
        PreferPHPUnitThisCallRector::class,
    ]);
