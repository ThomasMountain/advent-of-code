<?php

namespace App\Services\AdventOfCode\Y2026;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day1 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        $result = $this->getInput(1, 2026);
        $lines = $this->getLines($result);
        $collectLines = collect($lines);
        return $collectLines->countBy()->sortDesc()->take(3)->keys()->reduce(fn ($carry, $number) => $carry * $number, 1);
    }

    public function handleStep2(string $input): mixed
    {
        $result = $this->getInput(1, 2026);
        $lines = $this->getLines($result);
        $collectLines = collect($lines);
        return $collectLines->countBy()->sort()->take(3)->keys()->reduce(fn ($carry, $number) => $carry * $number, 1);
    }
}
