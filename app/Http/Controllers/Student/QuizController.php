<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $quizzes = Quiz::with(['category:id,name', 'creator:id,name'])
            ->published()
            ->withinSchedule()
            ->where(function (Builder $query) use ($user): void {
                $query->whereDoesntHave('assignedUsers')
                    ->orWhereHas('assignedUsers', fn (Builder $query): Builder => $query->whereKey($user->id));
            })
            ->withCount('questions')
            ->latest()
            ->paginate(9);

        return view('student.quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz): View
    {
        abort_unless($quiz->isAvailableFor(auth()->user()), 403);

        $quiz->load(['category:id,name', 'creator:id,name']);

        return view('student.quizzes.show', [
            'quiz' => $quiz,
            'attemptCount' => $quiz->attempts()->where('user_id', auth()->id())->count(),
        ]);
    }
}
