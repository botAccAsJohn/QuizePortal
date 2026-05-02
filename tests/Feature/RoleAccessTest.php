<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Quiz;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_teacher_cannot_access_admin_routes(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $response = $this->actingAs($teacher)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_student_cannot_access_teacher_routes(): void
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $response = $this->actingAs($student)->get(route('teacher.dashboard'));

        $response->assertForbidden();
    }

    public function test_teacher_cannot_update_another_teachers_quiz(): void
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $otherTeacher = User::factory()->create();
        $otherTeacher->assignRole('teacher');

        $category = Category::create([
            'name' => 'Science',
            'slug' => 'science',
        ]);

        $quiz = Quiz::create([
            'user_id' => $otherTeacher->id,
            'category_id' => $category->id,
            'title' => 'Protected Quiz',
            'slug' => 'protected-quiz',
            'pass_marks' => 1,
            'max_attempts' => 1,
            'total_marks' => 2,
        ]);

        $response = $this->actingAs($teacher)->patch(route('teacher.quizzes.update', $quiz), [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'category_id' => $category->id,
            'time_limit' => 10,
            'pass_marks' => 1,
            'max_attempts' => 1,
            'starts_at' => null,
            'ends_at' => null,
        ]);

        $response->assertForbidden();
    }
}
