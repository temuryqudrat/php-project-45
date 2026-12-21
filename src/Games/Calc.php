<?php

namespace BrainGames\Games\Calc;

use InvalidArgumentException;

use function BrainGames\Engine\run as runGame;

const DESCRIPTION = 'What is the result of the expression?';
const MIN_OPERAND = 0;
const MAX_OPERAND = 25;

function calculate(int $left, int $right, string $operation): int
{
    return match ($operation) {
        '+' => $left + $right,
        '-' => $left - $right,
        '*' => $left * $right,
        default => throw new InvalidArgumentException("Unsupported operation: {$operation}"),
    };
}

function run(): void
{
    runGame(DESCRIPTION, function (): array {
        $left = random_int(MIN_OPERAND, MAX_OPERAND);
        $right = random_int(MIN_OPERAND, MAX_OPERAND);
        $operations = ['+', '-', '*'];
        $operation = $operations[array_rand($operations)];

        $answer = calculate($left, $right, $operation);

        return ["{$left} {$operation} {$right}", (string) $answer];
    });
}
