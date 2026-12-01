<?php

namespace App\Services\AdventOfCode\Y2025;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class Day6 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        return "";
        foreach ($this->getLines($input) as $line) {
            $cleanedUpArray = $this->cleanupSpaces($line);
            $data[] = $cleanedUpArray;
        }

        $rows = count($data) - 1;          // last row = operators
        $cols = count($data[0]);

        $results = [];

        for ($col = 0; $col < $cols; $col++) {
            $operator = $data[$rows][$col];
            $operands = [];

            for ($row = 0; $row < $rows; $row++) {
                $operands[] = (int)$data[$row][$col];
            }

            if ($operator === '*') {
                $value = array_product($operands);
            } elseif ($operator === '+') {
                $value = array_sum($operands);
            } else {
                throw new Exception("Unknown operator: {$operator}");
            }

            $results[$col] = $value;
        }

        return array_sum($results);
    }

    public function handleStep2(string $input): int
    {
        $rows = collect(preg_split('/\R/', trim($input)));

        // Pad to equal width
        $width = $rows->max(fn($r) => strlen($r));
        $rows = $rows->map(fn($r) => str_pad($r, $width, ' '));

        $problems = [];
        $current = [];

        $prevWasEmpty = false;

        // Read columns right-to-left
        for ($col = $width - 1; $col >= 0; $col--) {

            // Get vertical slice
            $colValues = [];
            foreach ($rows as $r) {
                $colValues[] = $r[$col];
            }

            $isEmpty = collect($colValues)->every(fn($c) => $c === ' ');

            // Separator rule:
            if ($isEmpty && $prevWasEmpty) {
                // End of problem
                if (!empty($current)) {
                    $problems[] = $current;
                    $current = [];
                }
            } else {
                // Part of a problem
                $current[] = $colValues;
            }

            $prevWasEmpty = $isEmpty;
        }

        // Add last problem
        if (!empty($current)) {
            $problems[] = $current;
        }

        $total = 0;

        foreach ($problems as $problemCols) {

            $numbers = [];
            $currentDigits = [];
            $operator = null;

            foreach ($problemCols as $col) {

                // bottom char might be operator
                $bottom = trim(end($col));

                if ($bottom === '+' || $bottom === '*') {
                    // close existing number
                    if (!empty($currentDigits)) {
                        $numbers[] = (int) implode('', $currentDigits);
                        $currentDigits = [];
                    }
                    $operator = $bottom;
                    continue;
                }

                // extract digits from the column
                $digits = preg_replace('/\D/', '', implode('', $col));

                if ($digits !== '') {
                    // top at left means correct order
                    $currentDigits[] = $digits;
                }
            }

            if (!empty($currentDigits)) {
                $numbers[] = (int) implode('', $currentDigits);
            }

            // Apply operator
            if ($operator === '+') {
                $value = array_sum($numbers);
            } else {
                $value = array_product($numbers);
            }

            $total += $value;
        }

        return $total;
    }


    public function cleanupSpaces($line): array
    {
        // Replace all whitespace sequences with one space
        $cleanedLine = preg_replace('/\s+/', ' ', trim($line));

        return explode(' ', $cleanedLine);
    }
}
