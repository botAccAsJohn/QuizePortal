<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Factories\QuizFactory;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Creates 10 realistic quizzes with relationships:
     * - Each quiz has a teacher creator
     * - Each quiz is assigned to 2-3 random students
     * - Each quiz automatically gets 3 questions with 4 options each
     */
    public function run(): void
    {
        $teacher = User::where('email', 'teacher@quizportal.com')->first();
        $students = User::role('student')->get();

        if (!$teacher || $students->isEmpty()) {
            $this->command->warn('Teacher or students not found. Skipping quiz seeder.');
            return;
        }

        // Create 10 quizzes using factory
        $quizzes = Quiz::factory()
            ->count(10)
            ->state(function (array $attributes) use ($teacher) {
                return [
                    'user_id' => $teacher->id,
                ];
            })
            ->create();

        // Assign each quiz to 2-3 random students
        foreach ($quizzes as $quiz) {
            $randomStudents = $students->random(rand(2, min(3, $students->count())));
            $quiz->assignedUsers()->attach($randomStudents->pluck('id')->toArray());
        }

        $this->command->info('Created 10 quizzes with questions and options.');
    }
}
