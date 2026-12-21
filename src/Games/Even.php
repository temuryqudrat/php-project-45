<?php

namespace BrainGames\Games\Even;

use function BrainGames\Engine\run as runGame;

const DESCRIPTION = 'Answer "yes" if the number is even, otherwise answer "no".';
const MIN_NUMBER = 0;
const MAX_NUMBER = 100;

function isEven(int $number): bool
{
    return $number % 2 === 0;
}

function run(): void
{
    runGame(DESCRIPTION, function (): array {
        $number = random_int(MIN_NUMBER, MAX_NUMBER);
        $answer = isEven($number) ? 'yes' : 'no';

        return [(string) $number, $answer];
    });
}
