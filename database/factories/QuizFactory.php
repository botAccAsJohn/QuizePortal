<?php

namespace Database\Factories;

use App\Models\Quiz;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'user_id' => User::where('email', 'teacher@quizportal.com')->first()?->id ?? User::factory(),
            'category_id' => Category::inRandomOrder()->first()?->id,
            'title' => $title,
            'slug' => Str::slug($title) . '-' . $this->faker->unique()->numerify('###'),
            'description' => $this->faker->paragraph(),
            'time_limit' => $this->faker->randomElement([15, 30, 45, 60, 90, 120]),
            'total_marks' => $this->faker->randomElement([50, 75, 100]),
            'pass_marks' => $this->faker->randomElement([40, 50, 60, 70]),
            'max_attempts' => $this->faker->randomElement([1, 2, 3]),
            'is_published' => true,
            'starts_at' => Carbon::now()->subDays($this->faker->numberBetween(0, 30)),
            'ends_at' => Carbon::now()->addMonths(1),
        ];
    }

    /**
     * Quiz published state
     */
    public function published(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_published' => true,
                'starts_at' => Carbon::now()->subDays(5),
                'ends_at' => Carbon::now()->addMonths(1),
            ];
        });
    }

    /**
     * Quiz draft state
     */
    public function draft(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_published' => false,
                'starts_at' => Carbon::now()->addDays(10),
                'ends_at' => Carbon::now()->addMonths(2),
            ];
        });
    }

    /**
     * Quiz scheduled state (not yet started)
     */
    public function scheduled(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_published' => true,
                'starts_at' => Carbon::now()->addDays(3),
                'ends_at' => Carbon::now()->addMonths(1),
            ];
        });
    }

    /**
     * Quiz archived state (ended)
     */
    public function archived(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_published' => true,
                'starts_at' => Carbon::now()->subMonths(2),
                'ends_at' => Carbon::now()->subDays(5),
            ];
        });
    }

    /**
     * Create quiz with questions and options relationship
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Quiz $quiz) {
            // Create 3 questions for each quiz via factory (triggers afterCreating for options)
            for ($i = 1; $i <= 3; $i++) {
                $question = new \App\Models\Question([
                    'question_text' => match ($i) {
                        1 => 'What is the capital of France?',
                        2 => 'Which planet is known as the Red Planet?',
                        3 => 'What is the smallest prime number?',
                    },
                    'marks' => 1,
                    'order' => $i,
                ]);
                $question->quiz_id = $quiz->id;
                $question->save();

                // Manually create 4 options (1 correct, 3 incorrect)
                $options = [
                    ['option_text' => $this->faker->sentence(2), 'is_correct' => true],
                    ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
                    ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
                    ['option_text' => $this->faker->sentence(2), 'is_correct' => false],
                ];

                shuffle($options);
                $question->options()->createMany($options);
            }
        });
    }
}
