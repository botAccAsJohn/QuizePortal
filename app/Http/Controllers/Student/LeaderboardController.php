<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function show(Quiz $quiz): View
    {
        abort_unless($quiz->isAvailableFor(auth()->user()) || $quiz->attempts()->where('user_id', auth()->id())->exists(), 403);

        $leaders = QuizAttempt::with('user:id,name')
            ->select('user_id', 'score as best_score', 'submitted_at as first_submission')
            ->where('quiz_id', $quiz->id)
            ->where('status', 'completed')
            ->orderByDesc('score')
            ->orderBy('submitted_at')
            ->get()
            ->unique('user_id')
            ->values();

        return view('student.leaderboard.show', compact('quiz', 'leaders'));
    }
}
