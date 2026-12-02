<?php

namespace App\Services\AdventOfCode\Y2015;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day2 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        $totalArea = 0;

        foreach ($this->getLines($input) as $line) {
            [$length, $width, $height] = array_map('intval', explode('x', trim($line)));

            $sides = [$length * $width, $width * $height, $height * $length];

            $totalArea += 2 * array_sum($sides) + min($sides);
        }

        return $totalArea;
    }

    public function handleStep2(string $input): mixed
    {
        return 'TODO';
    }
}
