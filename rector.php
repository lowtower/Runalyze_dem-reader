<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
    ])
    ->withRootFiles()
    ->withIndent(indentChar: ' ', indentSize: 4)
    ->withTreatClassesAsFinal()
    ->withPhpVersion(PhpVersion::PHP_80)
    ->withPhpSets(
        php80: true
    )
    ->withSets([
        PHPUnitSetList::PHPUNIT_CODE_QUALITY,
    ])
    ->withTypeCoverageLevel(67)
    ->withTypeCoverageDocblockLevel(17)
    ->withDeadCodeLevel(72)
    ->withCodeQualityLevel(67)
    ->withCodingStyleLevel(20)
    ->withComposerBased(
        false,
        false,
        true,
        false,
    )
;
