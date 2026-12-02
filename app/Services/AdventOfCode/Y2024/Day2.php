<?php

namespace App\Services\AdventOfCode\Y2024;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day2 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return count(array_filter($this->parseReports($input), fn(array $levels) => $this->isSafe($levels)));
    }

    public function handleStep2(string $input): mixed
    {
        return count(array_filter($this->parseReports($input), fn(array $levels) => $this->isSafeWithDampener($levels)));
    }

    /** @return int[][] */
    private function parseReports(string $input): array
    {
        return array_map(
            fn(string $line) => array_map('intval', preg_split('/\s+/', trim($line))),
            $this->getLines($input)
        );
    }

    private function isSafeWithDampener(array $levels): bool
    {
        if ($this->isSafe($levels)) {
            return true;
        }

        foreach (array_keys($levels) as $index) {
            $without = $levels;
            unset($without[$index]);

            if ($this->isSafe(array_values($without))) {
                return true;
            }
        }

        return false;
    }

    private function isSafe(array $levels): bool
    {
        $diffs = [];
        for ($i = 1; $i < count($levels); $i++) {
            $diffs[] = $levels[$i] - $levels[$i - 1];
        }

        if ($diffs === []) {
            return true;
        }

        $allIncreasing = min($diffs) >= 1 && max($diffs) <= 3;
        $allDecreasing = min($diffs) >= -3 && max($diffs) <= -1;

        return $allIncreasing || $allDecreasing;
    }
}
