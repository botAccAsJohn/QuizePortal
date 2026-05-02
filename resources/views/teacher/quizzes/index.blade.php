<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">My Quizzes</h1>
                <p class="mt-1 text-sm text-slate-500">Build, publish, assign, and review every quiz you own.</p>
            </div>
            <a href="{{ route('teacher.quizzes.create') }}" class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Create Quiz</a>
        </div>
    </x-slot>

    <div class="grid gap-4">
        @forelse ($quizzes as $quiz)
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-xl font-semibold text-slate-900">{{ $quiz->title }}</h2>
                            <span class="{{ $quiz->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                {{ $quiz->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-slate-500">{{ $quiz->category->name ?? 'Uncategorized' }} | {{ $quiz->questions_count }} questions | {{ $quiz->attempts_count }} attempts</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Open</a>
                        <a href="{{ route('teacher.quizzes.edit', $quiz) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Edit</a>
                        <form method="POST" action="{{ route('teacher.quizzes.publish', $quiz) }}">
                            @csrf
                            @method('PATCH')
                            <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ $quiz->is_published ? 'Unpublish' : 'Publish' }}</button>
                        </form>
                        <form method="POST" action="{{ route('teacher.quizzes.destroy', $quiz) }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white" onclick="return confirm('Delete this quiz?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-3xl bg-white p-8 text-center shadow-sm">
                <p class="text-slate-500">No quizzes created yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $quizzes->links() }}
    </div>
</x-app-layout>
