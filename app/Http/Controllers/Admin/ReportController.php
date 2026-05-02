<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $attemptTrends = QuizAttempt::selectRaw('DATE(created_at) as attempt_date, COUNT(*) as total')
            ->whereDate('created_at', '>=', now()->subDays(6)->toDateString())
            ->groupBy('attempt_date')
            ->orderBy('attempt_date')
            ->get();

        $topQuizzes = Quiz::withCount('attempts')
            ->orderByDesc('attempts_count')
            ->take(5)
            ->get();

        return view('admin.reports.index', [
            'totalStudents' => User::role('student')->count(),
            'totalTeachers' => User::role('teacher')->count(),
            'completedAttempts' => QuizAttempt::where('status', 'completed')->count(),
            'averageScore' => round((float) QuizAttempt::whereNotNull('score')->avg('score'), 2),
            'attemptTrends' => $attemptTrends,
            'topQuizzes' => $topQuizzes,
        ]);
    }
}
