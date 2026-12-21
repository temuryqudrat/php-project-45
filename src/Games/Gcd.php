<?php

namespace BrainGames\Games\Gcd;

use function BrainGames\Engine\run as runGame;

const DESCRIPTION = 'Find the greatest common divisor of given numbers.';
const MIN_NUMBER = 1;
const MAX_NUMBER = 100;

function findGreatestCommonDivisor(int $left, int $right): int
{
    while ($right !== 0) {
        [$left, $right] = [$right, $left % $right];
    }

    return abs($left);
}

function run(): void
{
    runGame(DESCRIPTION, function (): array {
        $left = random_int(MIN_NUMBER, MAX_NUMBER);
        $right = random_int(MIN_NUMBER, MAX_NUMBER);
        $answer = findGreatestCommonDivisor($left, $right);

        return ["{$left} {$right}", (string) $answer];
    });
}
