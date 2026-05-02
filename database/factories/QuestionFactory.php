<?php

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $questionTexts = [
            'What is the capital of France?',
            'Which planet is known as the Red Planet?',
            'What is the smallest prime number?',
            'Who wrote Romeo and Juliet?',
            'What is the chemical symbol for gold?',
            'How many continents are there?',
            'What is the largest ocean on Earth?',
            'In what year did World War II end?',
            'What is the square root of 144?',
            'Which country is home to the kangaroo?',
            'What is the freezing point of water in Celsius?',
            'Who painted the Mona Lisa?',
            'How many sides does an octagon have?',
            'What is the capital of Japan?',
            'Which element has the atomic number 1?',
        ];

        static $questionIndex = 0;
        $questionIndex++;

        return [
            'question_text' => $questionTexts[($questionIndex - 1) % count($questionTexts)],
            'marks' => 1,
            'order' => $questionIndex % 3 ?: 3, // Cycles through 1, 2, 3
        ];
    }

    /**
     * Create question with options
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Question $question) {
            // Create 4 options (1 correct, 3 incorrect)
            $options = [
                ['option_text' => $this->faker->sentence(2), 'is_correct' => true],
                ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
                ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
                ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
            ];

            // Shuffle to randomize correct answer position
            shuffle($options);

            $question->options()->createMany($options);
        });
    }
}
