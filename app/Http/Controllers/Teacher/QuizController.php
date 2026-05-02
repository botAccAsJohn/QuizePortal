<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuizRequest;
use App\Http\Requests\UpdateQuizRequest;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(): View
    {
        $quizzes = auth()->user()->quizzes()
            ->with(['category:id,name'])
            ->withCount(['questions', 'attempts'])
            ->latest()
            ->paginate(10);

        return view('teacher.quizzes.index', compact('quizzes'));
    }

    public function create(): View
    {
        $this->authorize('create', Quiz::class);

        return view('teacher.quizzes.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreQuizRequest $request): RedirectResponse
    {
        $this->authorize('create', Quiz::class);

        $validated = $request->validated();

        $quiz = $request->user()->quizzes()->create([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['title']),
            'is_published' => (bool) ($validated['is_published'] ?? false),
            'total_marks' => 0,
        ]);

        return redirect()->route('teacher.quizzes.show', $quiz)->with('success', 'Quiz created. Add questions to make it ready.');
    }

    public function show(Quiz $quiz): View
    {
        $this->authorize('view', $quiz);

        $quiz->load([
            'category:id,name',
            'questions.options',
            'assignedUsers:id,name,email',
        ]);

        return view('teacher.quizzes.show', [
            'quiz' => $quiz,
            'students' => User::role('student')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function edit(Quiz $quiz): View
    {
        $this->authorize('update', $quiz);

        return view('teacher.quizzes.edit', [
            'quiz' => $quiz,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $this->authorize('update', $quiz);

        $validated = $request->validated();

        $quiz->update([
            ...$validated,
            'slug' => $this->uniqueSlug($validated['title'], $quiz),
            'is_published' => $quiz->is_published,
        ]);

        return redirect()->route('teacher.quizzes.index')->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        $this->authorize('delete', $quiz);

        $quiz->delete();

        return redirect()->route('teacher.quizzes.index')->with('success', 'Quiz deleted successfully.');
    }

    public function publish(Quiz $quiz): RedirectResponse
    {
        $this->authorize('publish', $quiz);

        $quiz->update([
            'is_published' => ! $quiz->is_published,
        ]);

        return back()->with('success', $quiz->fresh()->is_published ? 'Quiz published successfully.' : 'Quiz unpublished successfully.');
    }

    private function uniqueSlug(string $title, ?Quiz $ignore = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (
            Quiz::when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
