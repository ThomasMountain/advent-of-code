<?php

namespace App\Services\AdventOfCode\Y2015;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day4 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return $this->lowestNumberWithHashPrefix(trim($input), '00000');
    }

    public function handleStep2(string $input): mixed
    {
        return $this->lowestNumberWithHashPrefix(trim($input), '000000');
    }

    private function lowestNumberWithHashPrefix(string $key, string $prefix): int
    {
        for ($number = 0; ; $number++) {
            if (str_starts_with(md5($key . $number), $prefix)) {
                return $number;
            }
        }
    }
}
