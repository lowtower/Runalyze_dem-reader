<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use PhpCsFixer\Fixer\Phpdoc\GeneralPhpdocAnnotationRemoveFixer;
use PhpCsFixer\Fixer\Phpdoc\PhpdocNoPackageFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;
use Symplify\EasyCodingStandard\ValueObject\Set\SetList;

return ECSConfig::configure()
    ->withPaths([
        __DIR__ . '/src',
    ])
    ->withRootFiles()
    ->withRules([
        NoUnusedImportsFixer::class,
    ])
    ->withPreparedSets(
        common: true,
        psr12: true,
        perCs: true,
        cleanCode: true
    )
    ->withSets([
        SetList::PSR_12,
        SetList::DOCTRINE_ANNOTATIONS,
    ])
    ->withSkip([
        GeneralPhpdocAnnotationRemoveFixer::class,
        PhpdocNoPackageFixer::class,
    ])
;
