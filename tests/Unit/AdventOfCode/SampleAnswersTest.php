<?php

namespace Tests\Unit\AdventOfCode;

use App\Contracts\AdventChallenge;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Each day is checked against the worked example from its puzzle text.
 * A null expected answer means that step is not implemented yet and is skipped.
 */
class SampleAnswersTest extends TestCase
{
    #[DataProvider('challenges')]
    public function test_sample_answers(string $class, string $sample1, mixed $expected1, string $sample2, mixed $expected2): void
    {
        /** @var AdventChallenge $challenge */
        $challenge = new $class();

        if ($expected1 !== null) {
            $this->assertSame($expected1, $challenge->handleStep1($sample1), "{$class} step 1");
        }

        if ($expected2 !== null) {
            $this->assertSame($expected2, $challenge->handleStep2($sample2), "{$class} step 2");
        }
    }

    public static function challenges(): array
    {
        $y2024Day1 = "3   4\n4   3\n2   5\n1   3\n3   9\n3   3";

        $y2024Day2 = "7 6 4 2 1\n1 2 7 8 9\n9 7 6 2 1\n1 3 2 4 5\n8 6 4 4 1\n1 3 6 7 9";

        $y2024Day3 = "xmul(2,4)&mul[3,7]!^don't()_mul(5,5)+mul(32,64]do()(mul(11,8)mul(8,5))";

        $y2024Day4 = implode("\n", [
            'MMMSXXMASM', 'MSAMXMSMSA', 'AMXSXMAAMM', 'MSAMASMSMX', 'XMASAMXAMM',
            'XXAMMXXAMA', 'SMSMSASXSS', 'SAXAMASAAA', 'MAMMMXMMMM', 'MXMXAXMASX',
        ]);

        $y2024Day5 = implode("\n", [
            '47|53', '97|13', '97|61', '97|47', '75|29', '61|13', '75|53', '29|13', '97|29',
            '53|29', '61|53', '97|53', '61|29', '47|13', '75|47', '97|75', '47|61', '75|61',
            '47|29', '75|13', '53|13', '',
            '75,47,61,53,29', '97,61,53,29,13', '75,29,13', '75,97,47,61,53', '61,13,29', '97,13,75,29,47',
        ]);

        $y2024Day7 = implode("\n", [
            '190: 10 19', '3267: 81 40 27', '83: 17 5', '156: 15 6', '7290: 6 8 6 15',
            '161011: 16 10 13', '192: 17 8 14', '21037: 9 7 18 13', '292: 11 6 16 20',
        ]);

        $y2025Day1 = "L68\nL30\nR48\nL5\nR60\nL55\nL1\nL99\nR14\nL82";

        $y2025Day2 = '11-22,95-115,998-1012,1188511880-1188511890,222220-222224,1698522-1698528,'
            . '446443-446449,38593856-38593862,565653-565659,824824821-824824827,2121212118-2121212124';

        $y2025Day3 = "987654321111111\n811111111111119\n234234234234278\n818181911112111";

        $y2025Day4 = implode("\n", [
            '..@@.@@@@.', '@@@.@.@.@@', '@@@@@.@.@@', '@.@@@@..@.', '@@.@@@@.@@',
            '.@@@@@@@.@', '.@@@.@.@.@', '@.@@@.@@@@', '.@@@@@@@@.', '@.@.@@@.@.',
        ]);

        $y2025Day5 = "3-5\n10-14\n16-20\n12-18\n\n1\n5\n8\n11\n17\n32";

        // Columns matter: the blank padding in this worksheet is part of the input
        $y2025Day6 = "123 328  51 64 \n 45 64  387 23 \n  6 98  215 314\n*   +   *   +  ";

        $y2025Day7 = implode("\n", [
            '.......S.......', '...............', '.......^.......', '...............',
            '......^.^......', '...............', '.....^.^.^.....', '...............',
            '....^.^...^....', '...............', '...^.^...^.^...', '...............',
            '..^...^.....^..', '...............', '.^.^.^.^.^...^.', '...............',
        ]);

        return [
            '2024 day 1' => ['App\Services\AdventOfCode\Y2024\Day1', $y2024Day1, 11, $y2024Day1, 31],
            '2024 day 2' => ['App\Services\AdventOfCode\Y2024\Day2', $y2024Day2, 2, $y2024Day2, 4],
            '2024 day 3' => ['App\Services\AdventOfCode\Y2024\Day3', $y2024Day3, 161, $y2024Day3, 136],
            '2024 day 4' => ['App\Services\AdventOfCode\Y2024\Day4', $y2024Day4, 18, $y2024Day4, 9],
            '2024 day 5' => ['App\Services\AdventOfCode\Y2024\Day5', $y2024Day5, 143, $y2024Day5, 123],
            '2024 day 7' => ['App\Services\AdventOfCode\Y2024\Day7', $y2024Day7, 3749, $y2024Day7, 11387],

            '2015 day 1' => ['App\Services\AdventOfCode\Y2015\Day1', '(())', 0, '()())', 5],
            '2015 day 2' => ['App\Services\AdventOfCode\Y2015\Day2', "2x3x4\n1x1x10", 101, '', null],
            '2015 day 4' => ['App\Services\AdventOfCode\Y2015\Day4', 'abcdef', 609043, 'pqrstuv', null],
            '2015 day 5' => [
                'App\Services\AdventOfCode\Y2015\Day5',
                "ugknbfddgicrmopn\naaa\njchzalrnumimnmhp\nhaegwjzuvuyypxyu\ndvszwmarrgswjpkw", 2,
                "qjhvhtzxzqqjkmpb\nxxyxx\nuurcxstgmygtbstg\nieodomkazucvgmuy", 2,
            ],
            '2015 day 12 (json)' => [
                'App\Services\AdventOfCode\Y2015\Day12',
                '{"a":2,"b":4}', 6,
                '[1,{"c":"red","b":2},3]', 4,
            ],

            '2025 day 1' => ['App\Services\AdventOfCode\Y2025\Day1', $y2025Day1, 3, $y2025Day1, 6],
            '2025 day 2' => ['App\Services\AdventOfCode\Y2025\Day2', $y2025Day2, 1227775554, $y2025Day2, 4174379265],
            '2025 day 3' => ['App\Services\AdventOfCode\Y2025\Day3', $y2025Day3, 357, $y2025Day3, 3121910778619],
            '2025 day 5' => ['App\Services\AdventOfCode\Y2025\Day5', $y2025Day5, 3, $y2025Day5, 14],
            '2025 day 6' => ['App\Services\AdventOfCode\Y2025\Day6', $y2025Day6, 4277556, $y2025Day6, 3263827],
            '2025 day 7' => ['App\Services\AdventOfCode\Y2025\Day7', $y2025Day7, 21, $y2025Day7, null],
        ];
    }
}
