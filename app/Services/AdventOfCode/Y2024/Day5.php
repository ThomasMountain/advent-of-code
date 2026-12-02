<?php

namespace App\Services\AdventOfCode\Y2024;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;

class Day5 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        [$rules, $updates] = $this->parse($input);

        $total = 0;
        foreach ($updates as $update) {
            if ($this->isOrdered($update, $rules)) {
                $total += $this->middle($update);
            }
        }

        return $total;
    }

    public function handleStep2(string $input): mixed
    {
        [$rules, $updates] = $this->parse($input);

        $total = 0;
        foreach ($updates as $update) {
            if ($this->isOrdered($update, $rules)) {
                continue;
            }

            usort($update, fn(int $a, int $b) => match (true) {
                isset($rules["{$a}|{$b}"]) => -1,
                isset($rules["{$b}|{$a}"]) => 1,
                default => 0,
            });

            $total += $this->middle($update);
        }

        return $total;
    }

    /** @return array{0: array<string, true>, 1: int[][]} */
    private function parse(string $input): array
    {
        $rules = [];
        $updates = [];

        foreach ($this->getLines($input) as $line) {
            if (str_contains($line, '|')) {
                $rules[$line] = true;
            } else {
                $updates[] = array_map('intval', explode(',', $line));
            }
        }

        return [$rules, $updates];
    }

    private function isOrdered(array $update, array $rules): bool
    {
        foreach ($update as $i => $page) {
            foreach (array_slice($update, $i + 1) as $later) {
                if (isset($rules["{$later}|{$page}"])) {
                    return false;
                }
            }
        }

        return true;
    }

    private function middle(array $update): int
    {
        return $update[intdiv(count($update), 2)];
    }
}
