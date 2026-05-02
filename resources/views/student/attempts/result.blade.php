@php
    $quiz = $attempt->quiz;
    $answers = $attempt->answers->keyBy('question_id');
    $passed = ($attempt->score ?? 0) >= $quiz->pass_marks;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Quiz Result</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $quiz->title }} completed summary.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="rounded-3xl {{ $passed ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} p-6">
                <p class="text-sm font-medium">Final Score</p>
                <p class="mt-3 text-4xl font-bold">{{ $attempt->score ?? 0 }} / {{ $attempt->total_marks }}</p>
                <p class="mt-3 text-sm font-semibold">{{ $passed ? 'Passed' : 'Did not pass' }}</p>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pass Marks</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $quiz->pass_marks }}</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Submitted At</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $attempt->submitted_at?->format('d M Y, h:i A') ?? '-' }}</p>
                </div>
            </div>

            <a href="{{ route('student.leaderboard.show', $quiz) }}" class="mt-6 inline-flex rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">View Leaderboard</a>
        </div>

        <div class="space-y-4">
            @foreach ($quiz->questions as $question)
                @php
                    $answer = $answers->get($question->id);
                    $correctOption = $question->options->firstWhere('is_correct', true);
                @endphp
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-slate-400">Question {{ $loop->iteration }}</p>
                            <h2 class="mt-2 font-semibold text-slate-900">{{ $question->question_text }}</h2>
                        </div>
                        <span class="{{ $answer?->is_correct ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                            {{ $answer?->is_correct ? 'Correct' : 'Incorrect' }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-3 text-sm">
                        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-slate-700">
                            <span class="font-semibold">Your answer:</span> {{ $answer?->option?->option_text ?? 'Not answered' }}
                        </div>
                        <div class="rounded-2xl bg-emerald-50 px-4 py-3 text-emerald-700">
                            <span class="font-semibold">Correct answer:</span> {{ $correctOption?->option_text }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
