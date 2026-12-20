<?php

namespace BrainGames\Engine;

use function BrainGames\Cli\greeting;

const ROUNDS_COUNT = 3;

/** @param callable(): array{string, string} $generateRound */
function run(string $description, callable $generateRound): void
{
    $name = greeting();
    echo "{$description}\n";

    for ($round = 0; $round < ROUNDS_COUNT; $round++) {
        [$question, $correctAnswer] = $generateRound();
        echo "Question: {$question}\n";
        $answer = \cli\prompt('Your answer:', false, ' ');

        if ($answer !== $correctAnswer) {
            echo "'{$answer}' is the wrong answer ;(. The correct answer was '{$correctAnswer}'.\n";
            echo "Let's try again, {$name}!\n";
            return;
        }

        echo "Correct!\n";
    }

    echo "Congratulations, {$name}!\n";
}
