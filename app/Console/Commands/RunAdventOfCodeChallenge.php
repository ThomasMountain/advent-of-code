<?php

namespace App\Console\Commands;

use App\Services\AdventOfCode\ChallengeRunner;
use Illuminate\Console\Command;
use InvalidArgumentException;

class RunAdventOfCodeChallenge extends Command
{
    protected $signature = 'run {day?} {year?} {--sample}';

    protected $description = 'Runs the advent of code challenge for a specified date';

    public function handle(ChallengeRunner $runner): int
    {
        $day = (int)($this->argument('day') ?? now()->format('d'));
        $year = (int)($this->argument('year') ?? now()->format('Y'));

        $this->info("--- Running Advent of Code {$year} Day {$day} ---");

        try {
            $results = $runner->run($year, $day, (bool)$this->option('sample'));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        foreach ($results as $result) {
            $this->info("Step {$result->step} Answer: " . $result->answer);
            $this->comment('Time taken: ' . number_format($result->milliseconds, 2) . 'ms');
            $this->newLine();
        }

        return self::SUCCESS;
    }
}
