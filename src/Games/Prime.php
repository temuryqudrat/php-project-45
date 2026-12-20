<?php

namespace BrainGames\Games\Prime;

use function BrainGames\Engine\run;

const MIN_NUMBER = 1;
const MAX_NUMBER = 100;

function isPrime(int $number): bool
{
    if ($number < 2) {
        return false;
    }

    $limit = sqrt($number);
    for ($divisor = 2; $divisor <= $limit; $divisor++) {
        if ($number % $divisor === 0) {
            return false;
        }
    }

    return true;
}

function prime(): void
{
    run('Answer "yes" if given number is prime. Otherwise answer "no".', function (): array {
        $number = random_int(MIN_NUMBER, MAX_NUMBER);
        $answer = isPrime($number) ? 'yes' : 'no';

        return [(string) $number, $answer];
    });
}
