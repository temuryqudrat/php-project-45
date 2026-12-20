<?php

namespace BrainGames\Games\Even;

use function BrainGames\Engine\run;

const MIN_NUMBER = 0;
const MAX_NUMBER = 100;

function even(): void
{
    run('Answer "yes" if the number is even, otherwise answer "no".', function (): array {
        $number = random_int(MIN_NUMBER, MAX_NUMBER);
        $answer = $number % 2 === 0 ? 'yes' : 'no';

        return [(string) $number, $answer];
    });
}
