<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Student Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">See available quizzes and pick up where you left off.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Upcoming and Available Quizzes</h2>
                    <p class="text-sm text-slate-500">Published quizzes you can start right now.</p>
                </div>
                <a href="{{ route('student.quizzes.index') }}" class="text-sm font-semibold text-sky-600">View all</a>
            </div>

            <div class="mt-4 grid gap-4">
                @forelse ($availableQuizzes as $quiz)
                    <a href="{{ route('student.quizzes.show', $quiz) }}" class="rounded-2xl border border-slate-100 p-5 transition hover:border-sky-200 hover:bg-sky-50">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $quiz->title }}</p>
                                <p class="mt-2 text-sm text-slate-500">{{ $quiz->category->name ?? 'Uncategorized' }} | {{ $quiz->creator->name }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                {{ $quiz->time_limit ? $quiz->time_limit.' min' : 'No limit' }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-10 text-center text-slate-500">
                        No published quizzes are available for you yet.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Attempt History</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $attemptCount }}</p>
                <a href="{{ route('student.history.index') }}" class="mt-4 inline-flex text-sm font-semibold text-sky-600">Open full history</a>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Most Recent Attempt</h2>
                @if ($recentAttempt)
                    <p class="mt-4 font-medium text-slate-900">{{ $recentAttempt->quiz->title }}</p>
                    <p class="mt-2 text-sm text-slate-500">Status: {{ ucfirst(str_replace('_', ' ', $recentAttempt->status)) }}</p>
                    <p class="mt-2 text-sm text-slate-500">Score: {{ $recentAttempt->score ?? '-' }} / {{ $recentAttempt->quiz->total_marks }}</p>
                    <a href="{{ route('student.attempts.result', $recentAttempt) }}" class="mt-4 inline-flex rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">View Result</a>
                @else
                    <p class="mt-4 text-sm text-slate-500">You have not attempted any quiz yet.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
