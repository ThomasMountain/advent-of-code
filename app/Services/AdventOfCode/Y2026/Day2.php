<?php

namespace App\Services\AdventOfCode\Y2026;

use App\Contracts\AdventChallenge;
use App\Services\AdventOfCode\BaseChallenge;
use Illuminate\Support\Arr;

class Day2 extends BaseChallenge implements AdventChallenge
{
    public function handleStep1(string $input): mixed
    {
        // A group is
        //  red (r), orange (o), yellow (y), green (g), blue (b), and violet (v)
        // roygbv

        // For each character in $input we move the robot x spaces
        // Imagine a repeating pattern roygbvroygbvroygbv etc
        // Start at red (0)

        return '';

        $input = $this->getInput(2, 2026);
        $inputArray = str_split(trim($input));

        $stepFormation = [
            'r', 'o', 'y', 'g', 'b', 'v'
        ];

        $current = 'r';
        $steps = 0;

        foreach ($inputArray as $step) {
            // We must be within this loop. Question is do we go backwards (actually on to the next loop) forwards (same loop) or the same +6
            if ($step === $current) {
                $steps = $steps + 6;
            } else {
                $currentIndex = array_search($current, $stepFormation);
                $stepIndex = array_search($step, $stepFormation);

                if ($stepIndex > $currentIndex) {
                    // We are moving forward
                    $steps = $steps + ($stepIndex - $currentIndex);
                } else {
                    // We are moving backwards
                    $steps = $steps + (6 - ($currentIndex - $stepIndex));
                }
            }

            $current = $step;
        }

        return $steps;
    }

    public function handleStep2(string $input): mixed
    {
        $input = $this->getInput(2, 2026);
        $inputArray = str_split(trim($input));

        $stepFormation = [
            'r', 'o', 'y', 'g', 'b', 'v'
        ];

        /*
         * So, your job is to rearrange the colors in the robot's program so that each color causes the robot to move as far as possible. For example, suppose the robot had an initial program of rybryb:

            The robot starts at a red waypoint.
            The first instruction in the rearranged program could be r (distance 6), y (distance 2), or b (distance 4), so the first instruction should be r.
            The next instruction could again be r (distance 6), y (distance 2), or b (distance 4), so the next instruction should be r.
            Next, there are no more r instructions left to use; the options are y (distance 2) or b (distance 4). So, the next instruction should be b.
            Now, the options are b (distance 6) or y (distance 4), so the next instruction should again be b.
            Finally, the only instructions left are all y, so the last two instructions will both be y (distance 4, then distance 6).
            So, the program rybryb could be rearranged into rrbbyy, giving a total distance of 32.
        */

        // Start at r -> count all the other rs and remove them from the array. Add (6*(count of rs))
        // Future:  Handle the gap in between - go for the highest gap?
        // Then bump up through the array and count all the os and remove them from the array. Add (6*(count of os))

        $overallTotal = 0;

        $orderedInputs = [
            'r', 'v', 'b', 'g', 'y', 'o'
        ];

        $orderedInputsCount = array_count_values($inputArray);
        foreach ($orderedInputs as $item) {
            if(!isset($orderedInputsCount[$item])) {
                continue;
            }
            $countOfThatLetter = $orderedInputsCount[$item];
            if ($countOfThatLetter > 0) {
                $overallTotal = $overallTotal + ($countOfThatLetter * 6);
                $overallTotal = $overallTotal -1;
            }
        }

        return $overallTotal;
    }
}
