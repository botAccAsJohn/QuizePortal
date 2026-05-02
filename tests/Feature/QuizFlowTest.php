<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_student_can_only_view_assigned_quiz(): void
    {
        [$quiz, $assignedStudent] = $this->makeQuizWithQuestions();

        $otherStudent = User::factory()->create();
        $otherStudent->assignRole('student');

        $this->actingAs($assignedStudent)
            ->get(route('student.quizzes.show', $quiz))
            ->assertOk();

        $this->actingAs($otherStudent)
            ->get(route('student.quizzes.show', $quiz))
            ->assertForbidden();
    }

    public function test_student_can_start_and_submit_quiz_with_correct_grading(): void
    {
        [$quiz, $student] = $this->makeQuizWithQuestions();

        $startResponse = $this->actingAs($student)->post(route('student.quizzes.start', $quiz));

        $attempt = QuizAttempt::first();

        $startResponse->assertRedirect(route('student.attempts.show', $attempt));

        $answers = $quiz->questions()
            ->with('options')
            ->get()
            ->mapWithKeys(fn ($question) => [$question->id => $question->options->firstWhere('is_correct', true)->id])
            ->all();

        $submitResponse = $this->actingAs($student)->post(route('student.attempts.submit', $attempt), [
            'answers' => $answers,
        ]);

        $attempt->refresh();

        $this->assertSame('completed', $attempt->status);
        $this->assertSame($quiz->total_marks, $attempt->score);
        $this->assertCount($quiz->questions()->count(), $attempt->answers);
        $submitResponse->assertRedirect(route('student.attempts.result', $attempt));
    }

    public function test_student_cannot_exceed_max_attempts(): void
    {
        [$quiz, $student] = $this->makeQuizWithQuestions();

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $student->id,
            'score' => $quiz->total_marks,
            'total_marks' => $quiz->total_marks,
            'status' => 'completed',
            'started_at' => now()->subMinutes(10),
            'submitted_at' => now()->subMinutes(5),
        ]);

        $response = $this->actingAs($student)
            ->from(route('student.quizzes.show', $quiz))
            ->post(route('student.quizzes.start', $quiz));

        $response->assertRedirect(route('student.quizzes.show', $quiz));
        $response->assertSessionHas('error', 'You have used all allowed attempts for this quiz.');
        $this->assertSame(1, QuizAttempt::count());
    }

    private function makeQuizWithQuestions(): array
    {
        $teacher = User::factory()->create();
        $teacher->assignRole('teacher');

        $student = User::factory()->create();
        $student->assignRole('student');

        $category = Category::create([
            'name' => 'Mathematics',
            'slug' => 'mathematics',
        ]);

        $quiz = Quiz::create([
            'user_id' => $teacher->id,
            'category_id' => $category->id,
            'title' => 'Algebra Basics',
            'slug' => 'algebra-basics',
            'description' => 'An algebra quiz.',
            'time_limit' => 15,
            'total_marks' => 2,
            'pass_marks' => 1,
            'max_attempts' => 1,
            'is_published' => true,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHour(),
        ]);

        $questionOne = $quiz->questions()->create([
            'question_text' => '2 + 2 = ?',
            'marks' => 1,
            'order' => 1,
        ]);

        $questionOne->options()->createMany([
            ['option_text' => '3', 'is_correct' => false],
            ['option_text' => '4', 'is_correct' => true],
        ]);

        $questionTwo = $quiz->questions()->create([
            'question_text' => '5 x 3 = ?',
            'marks' => 1,
            'order' => 2,
        ]);

        $questionTwo->options()->createMany([
            ['option_text' => '15', 'is_correct' => true],
            ['option_text' => '10', 'is_correct' => false],
        ]);

        $quiz->assignedUsers()->sync([$student->id]);

        return [$quiz->fresh(), $student];
    }
}
