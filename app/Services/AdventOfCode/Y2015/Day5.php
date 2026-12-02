<?php

namespace App\Services\AdventOfCode\Y2015;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day5 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return count(array_filter($this->getLines($input), fn(string $word) => $this->isNiceV1($word)));
    }

    public function handleStep2(string $input): mixed
    {
        return count(array_filter($this->getLines($input), fn(string $word) => $this->isNiceV2($word)));
    }

    private function isNiceV1(string $word): bool
    {
        return preg_match_all('/[aeiou]/', $word) >= 3
            && preg_match('/(.)\1/', $word) === 1
            && preg_match('/ab|cd|pq|xy/', $word) === 0;
    }

    private function isNiceV2(string $word): bool
    {
        // A pair of letters that appears twice without overlapping, and a letter repeated with one between
        return preg_match('/(..).*\1/', $word) === 1
            && preg_match('/(.).\1/', $word) === 1;
    }
}
