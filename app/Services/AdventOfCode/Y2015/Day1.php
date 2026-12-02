<?php

namespace App\Services\AdventOfCode\Y2015;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day1 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return substr_count($input, '(') - substr_count($input, ')');
    }

    /** Position (1-based) of the first character that takes Santa into the basement. */
    public function handleStep2(string $input): mixed
    {
        $floor = 0;

        foreach (str_split($input) as $index => $char) {
            $floor += $char === '(' ? 1 : -1;

            if ($floor === -1) {
                return $index + 1;
            }
        }

        return null;
    }
}
