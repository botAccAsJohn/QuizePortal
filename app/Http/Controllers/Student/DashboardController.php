<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $availableQuizzes = Quiz::with(['category:id,name', 'creator:id,name'])
            ->published()
            ->withinSchedule()
            ->where(function (Builder $query) use ($user): void {
                $query->whereDoesntHave('assignedUsers')
                    ->orWhereHas('assignedUsers', fn (Builder $query): Builder => $query->whereKey($user->id));
            })
            ->latest('starts_at')
            ->take(5)
            ->get();

        return view('student.dashboard', [
            'availableQuizzes' => $availableQuizzes,
            'recentAttempt' => $user->attempts()->with('quiz:id,title,pass_marks,total_marks')->latest()->first(),
            'attemptCount' => $user->attempts()->count(),
        ]);
    }
}
