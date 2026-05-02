<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * Execution Order:
     * 1. RolePermissionSeeder - Creates roles (admin, teacher, student) and permissions
     * 2. UserSeeder - Creates test users and assigns roles
     * 3. CategorySeeder - Creates 5 quiz categories
     * 4. QuizSeeder - Creates 10 quizzes with questions and options, assigns to students
     * 5. QuizAttemptSeeder - Creates completed quiz attempts with full attempt history
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            QuizSeeder::class,
            QuizAttemptSeeder::class,
        ]);
    }
}
