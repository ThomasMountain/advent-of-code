# Advent of Code

My solutions to [Advent of Code](https://adventofcode.com) puzzles, built on Laravel.

## Install

Requires PHP 8.2+ and Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

## Add your puzzle input

Put each day's input in `storage/app/private/input/{year}/day-{day}.txt`, for example:

```
storage/app/private/input/2025/day-1.txt
```

Sample inputs from the puzzle text go in `storage/app/private/sample/{year}/day-{day}.txt`.

## Run a puzzle

```bash
php artisan run {day} {year}            # real input
php artisan run {day} {year} --sample   # sample input
```

Both parts are run and printed with timings. Leave out the arguments to use today's day and year.

## Tests

```bash
vendor/bin/phpunit tests/Unit
```

The unit tests check each solution against the sample answers from the puzzle text.

## Adding a day

Create `app/Services/AdventOfCode/Y{year}/Day{n}.php` extending `BaseChallenge` and implementing `AdventChallenge` (`handleStep1` and `handleStep2`).
