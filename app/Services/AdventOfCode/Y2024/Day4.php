<?php

namespace App\Services\AdventOfCode\Y2024;

use App\Contracts\AdventChallenge;
use App\Grid;
use App\Services\AdventOfCode\BaseChallenge;

class Day4 extends BaseChallenge implements AdventChallenge
{
    private const DIRECTIONS = [
        [-1, -1], [0, -1], [1, -1],
        [-1, 0],           [1, 0],
        [-1, 1],  [0, 1],  [1, 1],
    ];

    public function handleStep1(string $input): mixed
    {
        $grid = $this->parseGrid($input);
        $count = 0;

        for ($y = 0; $y < $grid->getHeight(); $y++) {
            for ($x = 0; $x < $grid->getWidth(); $x++) {
                if ($grid->getCell($x, $y) !== 'X') {
                    continue;
                }

                foreach (self::DIRECTIONS as [$dx, $dy]) {
                    if ($this->wordAt($grid, $x, $y, $dx, $dy, 'XMAS')) {
                        $count++;
                    }
                }
            }
        }

        return $count;
    }

    public function handleStep2(string $input): mixed
    {
        $grid = $this->parseGrid($input);
        $count = 0;

        for ($y = 0; $y < $grid->getHeight(); $y++) {
            for ($x = 0; $x < $grid->getWidth(); $x++) {
                if ($grid->getCell($x, $y) !== 'A') {
                    continue;
                }

                // Both diagonals through the A must read MAS in either direction
                $diagonalOne = $grid->getCell($x - 1, $y - 1) . $grid->getCell($x + 1, $y + 1);
                $diagonalTwo = $grid->getCell($x + 1, $y - 1) . $grid->getCell($x - 1, $y + 1);

                if (in_array($diagonalOne, ['MS', 'SM'], true) && in_array($diagonalTwo, ['MS', 'SM'], true)) {
                    $count++;
                }
            }
        }

        return $count;
    }

    private function wordAt(Grid $grid, int $x, int $y, int $dx, int $dy, string $word): bool
    {
        for ($i = 0; $i < strlen($word); $i++) {
            if ($grid->getCell($x + $i * $dx, $y + $i * $dy) !== $word[$i]) {
                return false;
            }
        }

        return true;
    }
}
