<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $quizIds = $user->quizzes()->pluck('id');

        $attempts = QuizAttempt::with('quiz:id,pass_marks')
            ->whereIn('quiz_id', $quizIds)
            ->where('status', 'completed')
            ->get();

        $passRate = $attempts->count() > 0
            ? round($attempts->filter(fn (QuizAttempt $attempt): bool => $attempt->score >= $attempt->quiz->pass_marks)->count() / $attempts->count() * 100)
            : 0;

        return view('teacher.dashboard', [
            'quizCount' => $quizIds->count(),
            'attemptCount' => QuizAttempt::whereIn('quiz_id', $quizIds)->count(),
            'passRate' => $passRate,
            'recentQuizzes' => $user->quizzes()->withCount('questions')->latest()->take(5)->get(),
        ]);
    }
}
