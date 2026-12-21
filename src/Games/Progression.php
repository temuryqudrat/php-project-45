<?php

namespace BrainGames\Games\Progression;

use function BrainGames\Engine\run as runGame;

const DESCRIPTION = 'What number is missing in the progression?';
const MIN_START = 1;
const MAX_START = 50;
const MIN_STEP = 1;
const MAX_STEP = 10;
const LENGTH = 10;

function run(): void
{
    runGame(DESCRIPTION, function (): array {
        $start = random_int(MIN_START, MAX_START);
        $step = random_int(MIN_STEP, MAX_STEP);
        $hiddenIndex = random_int(0, LENGTH - 1);
        $numbers = range($start, $start + (LENGTH - 1) * $step, $step);
        $correctAnswer = (string) $numbers[$hiddenIndex];
        $numbers[$hiddenIndex] = '..';

        return [implode(' ', $numbers), $correctAnswer];
    });
}
