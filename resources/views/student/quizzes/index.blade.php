<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Available Quizzes</h1>
            <p class="mt-1 text-sm text-slate-500">Choose a published quiz to view details or start an attempt.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($quizzes as $quiz)
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $quiz->category->name ?? 'Uncategorized' }}</span>
                    <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $quiz->questions_count }} questions</span>
                </div>
                <h2 class="mt-4 text-xl font-semibold text-slate-900">{{ $quiz->title }}</h2>
                <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($quiz->description, 120) ?: 'No description added for this quiz yet.' }}</p>

                <div class="mt-4 grid gap-3 text-sm text-slate-600">
                    <div>Teacher: {{ $quiz->creator->name }}</div>
                    <div>Time limit: {{ $quiz->time_limit ? $quiz->time_limit.' minutes' : 'Unlimited' }}</div>
                    <div>Max attempts: {{ $quiz->max_attempts }}</div>
                </div>

                <a href="{{ route('student.quizzes.show', $quiz) }}" class="mt-6 inline-flex rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">View Quiz</a>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 rounded-3xl bg-white px-6 py-12 text-center shadow-sm">
                <p class="text-slate-500">There are no available quizzes at the moment.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $quizzes->links() }}
    </div>
</x-app-layout>
