<?php

namespace Database\Factories;

use App\Models\AttemptAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttemptAnswer>
 */
class AttemptAnswerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'option_id' => null,
            'is_correct' => false,
        ];
    }

    /**
     * Answer is correct
     */
    public function correct(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_correct' => true,
            ];
        });
    }

    /**
     * Answer is incorrect
     */
    public function incorrect(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_correct' => false,
            ];
        });
    }

    /**
     * Answer is unanswered (no option selected)
     */
    public function unanswered(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'option_id' => null,
                'is_correct' => false,
            ];
        });
    }
}
