<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Quiz Title</label>
        <input id="title" name="title" value="{{ old('title', $quiz->title) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('title') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="4" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">{{ old('description', $quiz->description) }}</textarea>
        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="mb-2 block text-sm font-medium text-slate-700">Category</label>
        <select id="category_id" name="category_id" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
            <option value="">Uncategorized</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $quiz->category_id) === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="time_limit" class="mb-2 block text-sm font-medium text-slate-700">Time Limit (minutes)</label>
        <input id="time_limit" name="time_limit" type="number" min="1" max="300" value="{{ old('time_limit', $quiz->time_limit) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('time_limit') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="pass_marks" class="mb-2 block text-sm font-medium text-slate-700">Pass Marks</label>
        <input id="pass_marks" name="pass_marks" type="number" min="0" value="{{ old('pass_marks', $quiz->pass_marks) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('pass_marks') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="max_attempts" class="mb-2 block text-sm font-medium text-slate-700">Max Attempts</label>
        <input id="max_attempts" name="max_attempts" type="number" min="1" max="10" value="{{ old('max_attempts', $quiz->max_attempts ?: 1) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('max_attempts') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="starts_at" class="mb-2 block text-sm font-medium text-slate-700">Starts At</label>
        <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', optional($quiz->starts_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('starts_at') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ends_at" class="mb-2 block text-sm font-medium text-slate-700">Ends At</label>
        <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', optional($quiz->ends_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('ends_at') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>
