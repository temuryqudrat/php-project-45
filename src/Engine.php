<?php

namespace BrainGames\Engine;

use function cli\line;
use function cli\prompt;

const ROUNDS_COUNT = 3;

/** @param callable(): array{string, string} $generateRound */
function run(string $description, callable $generateRound): void
{
    line('Welcome to the Brain Games!');
    $name = prompt('May I have your name?', false, ' ');
    line("Hello, {$name}!");
    line($description);

    for ($round = 0; $round < ROUNDS_COUNT; $round++) {
        [$question, $correctAnswer] = $generateRound();
        line("Question: {$question}");
        $answer = prompt('Your answer:', false, ' ');

        if ($answer !== $correctAnswer) {
            line("'{$answer}' is the wrong answer ;(. The correct answer was '{$correctAnswer}'.");
            line("Let's try again, {$name}!");
            return;
        }

        line("Correct!");
    }

    line("Congratulations, {$name}!");
}
