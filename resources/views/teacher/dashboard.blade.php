<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Teacher Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Create quizzes, monitor attempts, and track pass rate.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-3">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">My Quizzes</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $quizCount }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total Attempts</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $attemptCount }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pass Rate</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $passRate }}%</p>
        </div>
    </div>

    <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Recent Quizzes</h2>
                <p class="text-sm text-slate-500">Quick access to the quizzes you last worked on.</p>
            </div>
            <a href="{{ route('teacher.quizzes.create') }}" class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Create Quiz</a>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($recentQuizzes as $quiz)
                <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="rounded-2xl border border-slate-100 p-5 transition hover:border-sky-200 hover:bg-sky-50">
                    <p class="font-semibold text-slate-900">{{ $quiz->title }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $quiz->questions_count }} questions</p>
                    <p class="mt-2 text-xs uppercase tracking-wide {{ $quiz->is_published ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $quiz->is_published ? 'Published' : 'Draft' }}
                    </p>
                </a>
            @empty
                <p class="text-sm text-slate-500">No quizzes yet. Start by creating your first quiz.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
