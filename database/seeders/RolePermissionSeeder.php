<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'manage users',
            'manage categories',
            'view reports',
            'manage all quizzes',
            'create quizzes',
            'update own quizzes',
            'delete own quizzes',
            'publish own quizzes',
            'manage questions',
            'assign quizzes',
            'view quiz results',
            'take quizzes',
            'view own attempts',
            'view leaderboard',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $admin = Role::findOrCreate('admin');
        $teacher = Role::findOrCreate('teacher');
        $student = Role::findOrCreate('student');

        $admin->syncPermissions(Permission::whereIn('name', $permissions)->get());
        $teacher->syncPermissions(Permission::whereIn('name', [
            'create quizzes',
            'update own quizzes',
            'delete own quizzes',
            'publish own quizzes',
            'manage questions',
            'assign quizzes',
            'view quiz results',
        ])->get());
        $student->syncPermissions(Permission::whereIn('name', [
            'take quizzes',
            'view own attempts',
            'view leaderboard',
        ])->get());

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
