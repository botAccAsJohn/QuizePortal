<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $attempts = auth()->user()->attempts()
            ->with('quiz:id,title,pass_marks,total_marks')
            ->latest()
            ->paginate(10);

        return view('student.history.index', compact('attempts'));
    }
}
