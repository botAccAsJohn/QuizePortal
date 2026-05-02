<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuizAttemptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates completed quiz attempts with answered questions:
     * - 8-10 completed attempts across different quizzes
     * - Mix of passed and failed attempts
     * - Automatic scoring based on correct answers
     * - Full answer history tracked
     */
    public function run(): void
    {
        // Get students - users with 'student' role via Spatie permission
        $students = User::role('student')->get();
        $quizzes = Quiz::where('is_published', true)->get();

        if ($students->isEmpty() || $quizzes->isEmpty()) {
            $this->command->warn('No students or published quizzes found. Skipping quiz attempt seeder.');
            return;
        }

        // Create 8-10 attempts
        for ($i = 0; $i < 10; $i++) {
            $student = $students->random();
            $quiz = $quizzes->random();

            // Check if student is assigned to this quiz
            if (!$quiz->assignedUsers->contains($student)) {
                // Assign student to quiz
                $quiz->assignedUsers()->attach($student->id);
            }

            // Create completed attempt with realistic answers
            QuizAttempt::factory()
                ->completed()
                ->state(function (array $attributes) use ($student, $quiz) {
                    return [
                        'quiz_id' => $quiz->id,
                        'user_id' => $student->id,
                        'total_marks' => 100,
                    ];
                })
                ->create();
        }

        $this->command->info('Created 10 quiz attempts with answered questions.');
    }
}
