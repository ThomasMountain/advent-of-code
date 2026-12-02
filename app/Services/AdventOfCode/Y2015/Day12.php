<?php

namespace App\Services\AdventOfCode\Y2015;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

// Holds the JSON "Abacus Framework" puzzle, which is 2015 Day 12 (the original command was labelled Day 6).
class Day12 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return $this->sumNumbers(json_decode($input, true), ignoreRed: false);
    }

    public function handleStep2(string $input): mixed
    {
        return $this->sumNumbers(json_decode($input, true), ignoreRed: true);
    }

    private function sumNumbers(mixed $data, bool $ignoreRed): int|float
    {
        if (is_int($data) || is_float($data)) {
            return $data;
        }

        if (!is_array($data)) {
            return 0;
        }

        // Objects (non-list arrays) containing the value "red" are ignored in step 2
        if ($ignoreRed && !array_is_list($data) && in_array('red', $data, true)) {
            return 0;
        }

        return array_sum(array_map(fn(mixed $value) => $this->sumNumbers($value, $ignoreRed), $data));
    }
}
