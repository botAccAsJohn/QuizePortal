<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $completedAttempts = QuizAttempt::with('quiz:id,pass_marks')
            ->where('status', 'completed')
            ->get();

        $passRate = $completedAttempts->count() > 0
            ? round($completedAttempts->filter(fn (QuizAttempt $attempt): bool => $attempt->score >= $attempt->quiz->pass_marks)->count() / $completedAttempts->count() * 100)
            : 0;

        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalQuizzes' => Quiz::count(),
            'attemptsToday' => QuizAttempt::whereDate('created_at', today())->count(),
            'passRate' => $passRate,
            'latestUsers' => User::with('roles')->latest()->take(5)->get(),
            'recentAttempts' => QuizAttempt::with(['quiz:id,title', 'user:id,name'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
