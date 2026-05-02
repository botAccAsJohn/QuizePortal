<?php

namespace Database\Factories;

use App\Models\QuizAttempt;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\QuizAttempt>
 */
class QuizAttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quiz = Quiz::inRandomOrder()->first();
        $startedAt = Carbon::now()->subHours($this->faker->numberBetween(1, 72));
        $submittedAt = $startedAt->clone()->addMinutes($this->faker->numberBetween(5, 30));

        return [
            'quiz_id' => $quiz?->id ?? Quiz::factory(),
            'user_id' => User::where('email', 'student@quizportal.com')->first()?->id ?? User::factory(),
            'score' => $this->faker->randomElement([0, 20, 40, 50, 60, 70, 80, 90, 100]),
            'total_marks' => 100,
            'status' => 'completed',
            'started_at' => $startedAt,
            'submitted_at' => $submittedAt,
        ];
    }

    /**
     * Quiz attempt in progress state
     */
    public function inProgress(): static
    {
        return $this->state(function (array $attributes) {
            $startedAt = Carbon::now()->subMinutes($this->faker->numberBetween(5, 30));
            return [
                'status' => 'in_progress',
                'started_at' => $startedAt,
                'submitted_at' => null,
            ];
        });
    }

    /**
     * Quiz attempt completed state
     */
    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $startedAt = Carbon::now()->subHours($this->faker->numberBetween(1, 72));
            return [
                'status' => 'completed',
                'started_at' => $startedAt,
                'submitted_at' => $startedAt->clone()->addMinutes($this->faker->numberBetween(5, 30)),
            ];
        });
    }

    /**
     * Quiz attempt abandoned state
     */
    public function abandoned(): static
    {
        return $this->state(function (array $attributes) {
            $startedAt = Carbon::now()->subDays($this->faker->numberBetween(1, 7));
            return [
                'status' => 'abandoned',
                'started_at' => $startedAt,
                'submitted_at' => null,
            ];
        });
    }

    /**
     * Create attempt with answered questions
     */
    public function configure(): static
    {
        return $this->afterCreating(function (QuizAttempt $attempt) {
            // Create answers for each question in the quiz
            foreach ($attempt->quiz->questions as $question) {
                // Get a random option (may or may not be correct)
                $option = $question->options()->inRandomOrder()->first();

                $attempt->answers()->create([
                    'question_id' => $question->id,
                    'option_id' => $option?->id,
                    'is_correct' => $option?->is_correct ?? false,
                ]);
            }

            // Recalculate score based on correct answers
            $correctAnswers = $attempt->answers()->where('is_correct', true)->count();
            $attempt->update([
                'score' => ($correctAnswers / $attempt->quiz->questions->count()) * $attempt->total_marks,
            ]);
        });
    }
}
