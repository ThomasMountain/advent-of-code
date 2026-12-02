<?php

namespace App\Services\AdventOfCode\Y2024;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day7 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return $this->totalCalibration($input, concatenation: false);
    }

    public function handleStep2(string $input): mixed
    {
        return $this->totalCalibration($input, concatenation: true);
    }

    private function totalCalibration(string $input, bool $concatenation): int
    {
        $total = 0;

        foreach ($this->getLines($input) as $line) {
            [$target, $numbers] = explode(':', $line, 2);
            $numbers = array_map('intval', explode(' ', trim($numbers)));

            if ($this->isReachable((int)$target, $numbers, $concatenation)) {
                $total += (int)$target;
            }
        }

        return $total;
    }

    private function isReachable(int $target, array $numbers, bool $concatenation): bool
    {
        return $this->reachable($numbers[0], array_slice($numbers, 1), $target, $concatenation);
    }

    private function reachable(int $accumulated, array $remaining, int $target, bool $concatenation): bool
    {
        if ($remaining === []) {
            return $accumulated === $target;
        }

        $next = $remaining[0];
        $rest = array_slice($remaining, 1);

        if ($this->reachable($accumulated + $next, $rest, $target, $concatenation)) {
            return true;
        }

        if ($this->reachable($accumulated * $next, $rest, $target, $concatenation)) {
            return true;
        }

        return $concatenation && $this->reachable((int)($accumulated . $next), $rest, $target, $concatenation);
    }
}
