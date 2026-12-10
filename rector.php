<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\ConvertStaticToSelfRector;
use Rector\CodingStyle\Rector\ClassMethod\MakeInheritedMethodVisibilitySameAsParentRector;
use Rector\Config\RectorConfig;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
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
    ->withSkip([
        // Preserve the public constructor's named argument and protected property name.
        ClassPropertyAssignToConstructorPromotionRector::class => [
            __DIR__ . '/src/Provider/AbstractFileProvider.php',
        ],
        // Providers remain extensible: preserve late static binding and public visibility.
        ConvertStaticToSelfRector::class => [
            __DIR__ . '/src/Provider/GeoTIFF/GeoTIFFReader.php',
            __DIR__ . '/src/Provider/GeoTIFF/SRTM1ArcSecondProvider.php',
            __DIR__ . '/src/Provider/GeoTIFF/SRTM4Provider.php',
        ],
        MakeInheritedMethodVisibilitySameAsParentRector::class => [
            __DIR__ . '/src/Provider/GeoTIFF/SRTM4Provider.php',
        ],
    ])
    ->withComposerBased(
        false,
        false,
        true,
        false,
    )
;
