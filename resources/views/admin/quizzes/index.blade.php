<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">All Quizzes</h1>
            <p class="mt-1 text-sm text-slate-500">Monitor every quiz created across the platform.</p>
        </div>
    </x-slot>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="pb-3">Quiz</th>
                        <th class="pb-3">Teacher</th>
                        <th class="pb-3">Category</th>
                        <th class="pb-3">Questions</th>
                        <th class="pb-3">Attempts</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($quizzes as $quiz)
                        <tr>
                            <td class="py-4">
                                <p class="font-medium text-slate-900">{{ $quiz->title }}</p>
                                <p class="text-xs text-slate-500">{{ $quiz->pass_marks }} pass marks</p>
                            </td>
                            <td class="py-4 text-slate-600">{{ $quiz->creator->name }}</td>
                            <td class="py-4 text-slate-600">{{ $quiz->category->name ?? 'Uncategorized' }}</td>
                            <td class="py-4 text-slate-600">{{ $quiz->questions_count }}</td>
                            <td class="py-4 text-slate-600">{{ $quiz->attempts_count }}</td>
                            <td class="py-4">
                                <span class="{{ $quiz->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $quiz->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white" onclick="return confirm('Delete this quiz?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500">No quizzes found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $quizzes->links() }}
        </div>
    </div>
</x-app-layout>
