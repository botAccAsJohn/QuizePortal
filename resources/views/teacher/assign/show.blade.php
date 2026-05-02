<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Assign Students</h1>
            <p class="mt-1 text-sm text-slate-500">Choose which students can access {{ $quiz->title }}.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('teacher.assign.store', $quiz) }}" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf

        <div class="mb-4 rounded-2xl bg-slate-50 px-4 py-3 text-sm text-slate-600">
            Leave everything unchecked if you want the quiz to stay open to all students once it is published.
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($students as $student)
                <label class="inline-flex items-start gap-3 rounded-2xl border border-slate-200 p-4">
                    <input type="checkbox" name="students[]" value="{{ $student->id }}" class="mt-1 rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked($quiz->assignedUsers->contains('id', $student->id))>
                    <span>
                        <span class="block font-medium text-slate-900">{{ $student->name }}</span>
                        <span class="block text-sm text-slate-500">{{ $student->email }}</span>
                    </span>
                </label>
            @empty
                <p class="text-sm text-slate-500">No active students available for assignment.</p>
            @endforelse
        </div>

        @error('students.*') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">Back</a>
            <button class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Save Assignments</button>
        </div>
    </form>
</x-app-layout>
