<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $quiz->title }}</h1>
            <p class="mt-1 text-sm text-slate-500">Review the quiz details before you begin.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $quiz->category->name ?? 'Uncategorized' }}</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Created by {{ $quiz->creator->name }}</span>
            </div>

            <p class="mt-6 text-slate-600">{{ $quiz->description ?: 'No description has been added for this quiz yet.' }}</p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Time Limit</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $quiz->time_limit ? $quiz->time_limit.' minutes' : 'Unlimited' }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pass Marks</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $quiz->pass_marks }} / {{ $quiz->total_marks }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Attempt Usage</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $attemptCount }} / {{ $quiz->max_attempts }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Availability</p>
                    <p class="mt-2 font-semibold text-slate-900">
                        {{ $quiz->starts_at?->format('d M Y h:i A') ?? 'Open now' }}
                        @if ($quiz->ends_at)
                            to {{ $quiz->ends_at->format('d M Y h:i A') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Ready to begin?</h2>
            <p class="mt-2 text-sm text-slate-500">Starting the quiz creates a new attempt immediately.</p>

            <form method="POST" action="{{ route('student.quizzes.start', $quiz) }}" class="mt-6">
                @csrf
                <button class="w-full rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white">Start Quiz</button>
            </form>

            <a href="{{ route('student.leaderboard.show', $quiz) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">
                View Leaderboard
            </a>
        </div>
    </div>
</x-app-layout>
