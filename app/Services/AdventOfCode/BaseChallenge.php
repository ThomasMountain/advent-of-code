<?php

namespace App\Services\AdventOfCode;

use App\Grid;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

abstract class BaseChallenge
{
    public function getInput(int $day, int $year): string
    {
        return $this->readStorageFile(self::inputPath($year, $day));
    }

    public function getSampleInput(int $day, int $year): string
    {
        return $this->readStorageFile(self::samplePath($year, $day));
    }

    private function readStorageFile(string $path): string
    {
        if (!Storage::exists($path)) {
            throw new InvalidArgumentException("Missing file: storage/app/private/{$path}");
        }

        return Storage::get($path);
    }

    /** Storage-relative path of a day's puzzle input, e.g. input/2025/day-1.txt */
    public static function inputPath(int $year, int $day): string
    {
        return "input/{$year}/day-{$day}.txt";
    }

    /** Storage-relative path of a day's sample input, e.g. sample/2025/day-1.txt */
    public static function samplePath(int $year, int $day): string
    {
        return "sample/{$year}/day-{$day}.txt";
    }

    public function getLines(string $input): array
    {
        $linesArray = array_map(fn($line) => str_replace("\r", '', $line), explode("\n", $input));
        return array_filter($linesArray, fn($line) => $line !== "");
    }

    public function parseGrid(string $input): Grid
    {
        return Grid::fromInput($input);
    }

    public function getCsv(string $input): array
    {
        return str_getcsv($input, ',', '"', '\\');
    }

    public function getNeighbors(array $grid, int $row, int $col): array
    {
        $neighbors = [];
        for ($i = $row - 1; $i <= $row + 1; $i++) {
            for ($j = $col - 1; $j <= $col + 1; $j++) {
                if (
                    $i >= 0 && $i < count($grid) &&
                    $j >= 0 && $j < count($grid[$i]) &&
                    !($i === $row && $j === $col)
                ) {
                    $neighbors[] = $grid[$i][$j];
                }
            }
        }
        return $neighbors;
    }
}
