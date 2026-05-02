<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $quiz->title }}</h1>
                <p class="mt-1 text-sm text-slate-500">Answer every question and submit before time runs out.</p>
            </div>

            @if (! is_null($remainingSeconds))
                <div x-data="{ seconds: {{ $remainingSeconds }} }" x-init="setInterval(() => { if (seconds > 0) { seconds-- } else { $refs.quizForm.submit() } }, 1000)" class="rounded-2xl bg-rose-50 px-5 py-3 text-rose-700">
                    <div class="text-xs uppercase tracking-wide">Time Remaining</div>
                    <div class="mt-2 text-2xl font-bold">
                        <span x-text="Math.floor(seconds / 60)"></span>:<span x-text="String(Math.floor(seconds % 60)).padStart(2, '0')"></span>
                    </div>
                </div>
            @endif
        </div>
    </x-slot>

    <form method="POST" action="{{ route('student.attempts.submit', $attempt) }}" x-ref="quizForm" class="space-y-6">
        @csrf

        @foreach ($quiz->questions as $question)
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Question {{ $loop->iteration }}</p>
                        <h2 class="mt-2 text-lg font-semibold text-slate-900">{{ $question->question_text }}</h2>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $question->marks }} mark(s)</span>
                </div>

                <div class="mt-5 space-y-3">
                    @foreach ($question->options as $option)
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-sky-200 hover:bg-sky-50">
                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->id }}" class="mt-1 border-slate-300 text-sky-600 focus:ring-sky-500">
                            <span class="text-sm text-slate-700">{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-end">
            <button class="rounded-full bg-slate-900 px-6 py-3 text-sm font-semibold text-white">Submit Quiz</button>
        </div>
    </form>
</x-app-layout>
