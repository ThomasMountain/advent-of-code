<?php

namespace App\Services\AdventOfCode;

readonly class StepResult
{
    public function __construct(
        public int $step,
        public mixed $answer,
        public float $milliseconds,
    ) {
    }
}
