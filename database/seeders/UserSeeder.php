<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin User', 'email' => 'admin@quizportal.com', 'role' => 'admin'],
            ['name' => 'Test Teacher', 'email' => 'teacher@quizportal.com', 'role' => 'teacher'],
            ['name' => 'Test Student', 'email' => 'student@quizportal.com', 'role' => 'student'],
            ['name' => 'John Doe', 'email' => 'john@quizportal.com', 'role' => 'student'],
            ['name' => 'Jane Smith', 'email' => 'jane@quizportal.com', 'role' => 'student'],
        ];

        foreach ($users as $payload) {
            $user = User::updateOrCreate(
                ['email' => $payload['email']],
                [
                    'name' => $payload['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$payload['role']]);
        }
    }
}
