<?php

declare(strict_types = 1);

use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Rector\PHPUnit\CodeQuality\Rector\Class_\PreferPHPUnitSelfCallRector;
use Rector\PHPUnit\CodeQuality\Rector\Class_\PreferPHPUnitThisCallRector;

// the library supports PHP 8.3 and later: no syntax from newer versions
return RectorConfig::configure()
    ->withParallel(maxNumberOfProcess: 2)
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests'])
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
        // the order of the properties is the order of the elements, and a promoted property moves to the end
        ClassPropertyAssignToConstructorPromotionRector::class => [__DIR__ . '/src/TemplateProvider/BMEcat/Node'],
    ]);
