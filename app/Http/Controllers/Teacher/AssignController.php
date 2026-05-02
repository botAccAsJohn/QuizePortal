<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AssignController extends Controller
{
    public function show(Quiz $quiz): View
    {
        $this->authorize('update', $quiz);

        return view('teacher.assign.show', [
            'quiz' => $quiz->load('assignedUsers:id'),
            'students' => User::role('student')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        $validated = request()->validate([
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:users,id'],
        ]);

        $quiz->assignedUsers()->sync($validated['students'] ?? []);

        return redirect()->route('teacher.quizzes.show', $quiz)->with('success', 'Quiz assignments updated successfully.');
    }
}
