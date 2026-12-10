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

namespace Runalyze\DEM\Provider;

trait GuessInvalidValuesTrait
{
    /**
     * @param array<int|float|bool> $elevationOnBoundingBox elevation data on [p0, p1, p2, p3]
     * @param-out array<int|float|bool> $elevationOnBoundingBox
     */
    protected function guessInvalidValuesOnBox(array &$elevationOnBoundingBox): void
    {
        $validValues = array_filter($elevationOnBoundingBox, fn (int|float|bool $val): bool => $val !== false);
        $numValidValues = count($validValues);

        if ($numValidValues > 0) {
            $average = array_sum($validValues) / $numValidValues;

            foreach ($elevationOnBoundingBox as $i => $value) {
                if ($value === false) {
                    $elevationOnBoundingBox[$i] = $average;
                }
            }
        }
    }
}
