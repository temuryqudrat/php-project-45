<?php

namespace BrainGames\Games\Calc;

use function BrainGames\Engine\run;

const MIN_OPERAND = 0;
const MAX_OPERAND = 25;

function calc(): void
{
    run('What is the result of the expression?', function (): array {
        $left = random_int(MIN_OPERAND, MAX_OPERAND);
        $right = random_int(MIN_OPERAND, MAX_OPERAND);
        $operations = ['+', '-', '*'];
        $operation = $operations[array_rand($operations)];

        $answer = match ($operation) {
            '+' => $left + $right,
            '-' => $left - $right,
            '*' => $left * $right,
        };

        return ["{$left} {$operation} {$right}", (string) $answer];
    });
}
