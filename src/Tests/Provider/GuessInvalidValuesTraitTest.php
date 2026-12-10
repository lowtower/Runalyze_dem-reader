<?php

declare(strict_types=1);

/*
 * This file is part of the Runalyze DEM Reader.
 *
 * (c) RUNALYZE <mail@runalyze.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Runalyze\DEM\Tests\Provider;

use PHPUnit\Framework\TestCase;
use Runalyze\DEM\Provider\GuessInvalidValuesTrait;

final class GuessInvalidValuesTraitTest extends TestCase
{
    public function testEmptyBoundingBox(): void
    {
        $this->assertSame([false, false, false, false], $this->guessInvalidValues([false, false, false, false]));
    }

    public function testBoundingBoxWithAllValidEntries(): void
    {
        $this->assertSame([42, 42, 42, 42], $this->guessInvalidValues([42, 42, 42, 42]));
    }

    public function testBoundingBoxWithInvalidEntries(): void
    {
        $this->assertSame([3, 22.5, 42, 22.5], $this->guessInvalidValues([3, false, 42, false]));
    }

    /**
     * @param array<int|float|bool> $box
     * @return array<int|float|bool>
     */
    private function guessInvalidValues(array $box): array
    {
        $provider = new class() {
            use GuessInvalidValuesTrait {
                guessInvalidValuesOnBox as public;
            }
        };
        $provider->guessInvalidValuesOnBox($box);

        return $box;
    }
}
