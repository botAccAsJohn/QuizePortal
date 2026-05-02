<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttemptAnswer;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttemptController extends Controller
{
    public function start(Quiz $quiz): RedirectResponse
    {
        $user = auth()->user();

        if (! $quiz->isAvailableFor($user)) {
            return back()->with('error', 'This quiz is not currently available to you.');
        }

        $count = $quiz->attempts()->where('user_id', $user->id)->count();

        if ($count >= $quiz->max_attempts) {
            return back()->with('error', 'You have used all allowed attempts for this quiz.');
        }

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'status' => 'in_progress',
            'total_marks' => $quiz->total_marks,
            'started_at' => now(),
        ]);

        return redirect()->route('student.attempts.show', $attempt)->with('success', 'Quiz started successfully.');
    }

    public function show(QuizAttempt $attempt): View|RedirectResponse
    {
        $this->authorize('view', $attempt);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('student.attempts.result', $attempt);
        }

        $quiz = $attempt->quiz()->with('questions.options')->firstOrFail();
        $remainingSeconds = null;

        if ($quiz->time_limit) {
            $elapsed = now()->diffInSeconds($attempt->started_at);
            $limit = $quiz->time_limit * 60;

            if ($elapsed >= $limit) {
                $this->finalizeAttempt($attempt, []);

                return redirect()->route('student.attempts.result', $attempt)->with('error', 'Time expired. Your quiz was auto-submitted.');
            }

            $remainingSeconds = $limit - $elapsed;
        }

        return view('student.attempts.show', compact('attempt', 'quiz', 'remainingSeconds'));
    }

    public function submit(Request $request, QuizAttempt $attempt): RedirectResponse
    {
        $this->authorize('view', $attempt);

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('student.attempts.result', $attempt);
        }

        $quiz = $attempt->quiz;

        if ($quiz->time_limit) {
            $elapsed = now()->diffInSeconds($attempt->started_at);
            $limit = $quiz->time_limit * 60;

            if ($elapsed > $limit + 15) {
                $this->finalizeAttempt($attempt, []);

                return redirect()->route('student.attempts.result', $attempt)->with('error', 'Time expired. Your quiz was auto-submitted.');
            }
        }

        $this->finalizeAttempt($attempt, $request->input('answers', []));

        return redirect()->route('student.attempts.result', $attempt)->with('success', 'Quiz submitted successfully.');
    }

    public function result(QuizAttempt $attempt): View
    {
        $this->authorize('view', $attempt);

        $attempt->load([
            'quiz.questions.options',
            'answers.question',
            'answers.option',
        ]);

        return view('student.attempts.result', compact('attempt'));
    }

    private function finalizeAttempt(QuizAttempt $attempt, array $answers): void
    {
        $attempt->loadMissing('quiz.questions.options');

        DB::transaction(function () use ($attempt, $answers): void {
            $attempt->answers()->delete();

            $score = 0;

            foreach ($attempt->quiz->questions as $question) {
                $selectedId = $answers[$question->id] ?? null;
                $selectedOption = $selectedId ? $question->options->firstWhere('id', (int) $selectedId) : null;
                $isCorrect = (bool) ($selectedOption?->is_correct);

                if ($isCorrect) {
                    $score += $question->marks;
                }

                AttemptAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'option_id' => $selectedOption?->id,
                    'is_correct' => $isCorrect,
                ]);
            }

            $attempt->update([
                'score' => $score,
                'status' => 'completed',
                'submitted_at' => now(),
            ]);
        });
    }
}
