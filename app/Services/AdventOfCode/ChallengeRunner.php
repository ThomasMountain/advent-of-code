<?php

namespace App\Services\AdventOfCode;

use App\Contracts\AdventChallenge;
use InvalidArgumentException;

/**
 * Finds and runs the solution classes in App\Services\AdventOfCode\YYYY\DayN.
 * Output and persistence are left to the calling command.
 */
class ChallengeRunner
{
    /**
     * @return StepResult[] One result per step, in order.
     * @throws InvalidArgumentException if no solution exists for that day.
     */
    public function run(int $year, int $day, bool $sample = false): array
    {
        $challenge = $this->makeChallenge($year, $day);

        $input = $sample
            ? $challenge->getSampleInput($day, $year)
            : $challenge->getInput($day, $year);

        return [
            $this->runStep(1, fn() => $challenge->handleStep1($input)),
            $this->runStep(2, fn() => $challenge->handleStep2($input)),
        ];
    }

    private function makeChallenge(int $year, int $day): AdventChallenge
    {
        $class = "App\\Services\\AdventOfCode\\Y{$year}\\Day{$day}";

        if (!class_exists($class)) {
            throw new InvalidArgumentException("Challenge not found: {$class}");
        }

        return app($class);
    }

    private function runStep(int $step, callable $solve): StepResult
    {
        $start = hrtime(true);
        $answer = $solve();
        $milliseconds = (hrtime(true) - $start) / 1_000_000;

        return new StepResult($step, $answer, $milliseconds);
    }
}
