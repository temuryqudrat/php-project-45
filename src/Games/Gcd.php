<?php

namespace BrainGames\Games\Gcd;

use function BrainGames\Engine\run;

const MIN_NUMBER = 1;
const MAX_NUMBER = 100;

function gcd(): void
{
    run('Find the greatest common divisor of given numbers.', function (): array {
        $left = random_int(MIN_NUMBER, MAX_NUMBER);
        $right = random_int(MIN_NUMBER, MAX_NUMBER);
        $question = "{$left} {$right}";

        while ($right !== 0) {
            [$left, $right] = [$right, $left % $right];
        }

        return [$question, (string) $left];
    });
}
