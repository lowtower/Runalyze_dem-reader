<?php

/*
 * This file is part of the Runalyze DEM Reader.
 *
 * (c) RUNALYZE <mail@runalyze.com>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Runalyze\DEM\Interpolation;

use Runalyze\DEM\Exception\InvalidArgumentException;

class LambdaInterpolation implements InterpolationInterface
{
    use ArgumentsCheckTrait;

    /**
     * @var \Closure
     */
    protected $Lambda;

    /**
     * LambdaInterpolation constructor.
     * @throws InvalidArgumentException
     */
    public function __construct(\Closure $interpolationFunction)
    {
        if (! $this->isValidClosure($interpolationFunction)) {
            throw new InvalidArgumentException('Provided closure does not fulfill the requirements.');
        }

        $this->Lambda = $interpolationFunction;
    }

    protected function isValidClosure(\Closure $function): bool
    {
        $Reflection = new \ReflectionFunction($function);

        return $Reflection->getNumberOfRequiredParameters() === 3;
    }

    /**
     * p0------------p1
     * |      |
     * |      y
     * |      |
     * |--x-- Z
     * |
     * p2------------p3
     *
     * @param  float                    $x                      x position of Z within bounding box, required: $x in [0.0, 1.0]
     * @param  float                    $y                      y position of Z within bounding box, required: $y in [0.0, 1.0]
     * @param  array<int|float|bool>                    $elevationOnBoundingBox elevation data on [p0, p1, p2, p3]
     * @return int                      estimated elevation on point Z
     * @throws InvalidArgumentException
     */
    public function interpolate($x, $y, array $elevationOnBoundingBox): mixed
    {
        $this->checkArguments($x, $y, $elevationOnBoundingBox);

        return $this->Lambda->__invoke($x, $y, $elevationOnBoundingBox);
    }
}
