<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function index(Quiz $quiz): View
    {
        $this->authorize('view', $quiz);

        $attempts = $quiz->attempts()
            ->with('user:id,name,email')
            ->latest('submitted_at')
            ->paginate(10);

        return view('teacher.results.index', compact('quiz', 'attempts'));
    }
}
