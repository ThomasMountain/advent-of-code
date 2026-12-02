<?php

namespace App\Services\AdventOfCode\Y2024;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day3 extends BaseChallenge implements AdventChallenge
{
    private const MUL = '/\b[a-z_]*mul\((-?\d+),\s*(-?\d+)\)/';

    private const MUL_OR_TOGGLE = '/\b[a-z_]*mul\((-?\d+),\s*(-?\d+)\)|\bdo\(\)|\bdon\'t\(\)/';

    public function handleStep1(string $input): mixed
    {
        preg_match_all(self::MUL, $input, $matches, PREG_SET_ORDER);

        return array_sum(array_map(fn(array $match) => (int)$match[1] * (int)$match[2], $matches));
    }

    public function handleStep2(string $input): mixed
    {
        preg_match_all(self::MUL_OR_TOGGLE, $input, $matches, PREG_SET_ORDER);

        $enabled = true;
        $total = 0;

        foreach ($matches as $match) {
            if ($match[0] === 'do()') {
                $enabled = true;
            } elseif ($match[0] === "don't()") {
                $enabled = false;
            } elseif ($enabled) {
                $total += (int)$match[1] * (int)$match[2];
            }
        }

        return $total;
    }
}
