<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Categories</h1>
            <p class="mt-1 text-sm text-slate-500">Organize quizzes by subject or topic.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="rounded-3xl bg-white p-6 shadow-sm">
            @csrf
            <h2 class="text-lg font-semibold text-slate-900">Create Category</h2>

            <div class="mt-4">
                <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                <input id="name" name="name" value="{{ old('name') }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="mt-4">
                <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <button class="mt-6 rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Save Category</button>
        </form>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Existing Categories</h2>
            <div class="mt-4 space-y-4">
                @forelse ($categories as $category)
                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-100 p-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="font-medium text-slate-900">{{ $category->name }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $category->description }}</p>
                            <p class="mt-1 text-xs uppercase tracking-wide text-slate-400">{{ $category->quizzes_count }} quizzes</p>
                        </div>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white" onclick="return confirm('Delete this category?')">Delete</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No categories available.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
