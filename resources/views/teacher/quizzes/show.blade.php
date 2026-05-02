<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-bold text-slate-900">{{ $quiz->title }}</h1>
                    <span class="{{ $quiz->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                        {{ $quiz->is_published ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <p class="mt-1 text-sm text-slate-500">{{ $quiz->description ?: 'No description added yet.' }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('teacher.results.index', $quiz) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Results</a>
                <a href="{{ route('teacher.assign.show', $quiz) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Assign Students</a>
                <a href="{{ route('teacher.quizzes.edit', $quiz) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Edit Quiz</a>
                <form method="POST" action="{{ route('teacher.quizzes.publish', $quiz) }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">{{ $quiz->is_published ? 'Unpublish' : 'Publish' }}</button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-6">
            {{-- Quiz Summary --}}
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Quiz Summary</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Category</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $quiz->category->name ?? 'Uncategorized' }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Time Limit</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $quiz->time_limit ? $quiz->time_limit.' min' : 'Unlimited' }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Total Marks</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $quiz->total_marks }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-500">Pass Marks</p>
                        <p class="mt-2 font-semibold text-slate-900">{{ $quiz->pass_marks }}</p>
                    </div>
                </div>
            </div>

            {{-- Add Question Manually --}}
            <div class="rounded-3xl bg-white p-6 shadow-sm" x-data="{ options: [{ text: '', correct: true }, { text: '', correct: false }] }">
                <h2 class="text-lg font-semibold text-slate-900">Add Question</h2>
                <form method="POST" action="{{ route('teacher.questions.store', $quiz) }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Question Text</label>
                        <textarea name="question_text" rows="4" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">{{ old('question_text') }}</textarea>
                        @error('question_text') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Marks</label>
                            <input name="marks" type="number" min="1" value="{{ old('marks', 1) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            @error('marks') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Display Order</label>
                            <input name="order" type="number" min="1" value="{{ old('order', $quiz->questions->count() + 1) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                            @error('order') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label class="block text-sm font-medium text-slate-700">Options</label>
                            <button type="button" @click="if (options.length < 6) options.push({ text: '', correct: false })" class="text-sm font-semibold text-sky-600">Add option</button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(option, index) in options" :key="index">
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="flex items-start gap-3">
                                        <input :name="'options[' + index + '][option_text]'" x-model="option.text" placeholder="Option text" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                                        <label class="mt-2 inline-flex shrink-0 items-center gap-2 text-sm text-slate-600">
                                            <input :name="'options[' + index + '][is_correct]'" type="hidden" value="0">
                                            <input type="checkbox" :name="'options[' + index + '][is_correct]'" value="1" x-model="option.correct" @change="if (option.correct) { options.forEach((item, itemIndex) => item.correct = itemIndex === index) }" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                                            Correct
                                        </label>
                                        <button type="button" @click="if (options.length > 2) options.splice(index, 1)" class="text-xs font-semibold text-rose-600">Remove</button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        @error('options') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Save Question</button>
                </form>
            </div>

            {{-- Import Questions via CSV --}}
            <div class="rounded-3xl bg-white p-6 shadow-sm" x-data="{ open: false, dragging: false }" id="csv-import-panel">
                <button
                    type="button"
                    @click="open = !open"
                    class="flex w-full items-center justify-between"
                >
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-2xl bg-sky-50">
                            <svg class="h-5 w-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-900">Import Questions via CSV</p>
                            <p class="text-xs text-slate-500">Bulk-add questions from a spreadsheet</p>
                        </div>
                    </div>
                    <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </button>

                <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mt-5 space-y-5">

                    {{-- CSV row-level errors from previous import --}}
                    @if (session('csv_errors') && count(session('csv_errors')) > 0)
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4">
                            <p class="mb-2 text-sm font-semibold text-rose-700">Rows skipped during last import:</p>
                            <ul class="space-y-1">
                                @foreach (session('csv_errors') as $csvError)
                                    <li class="text-xs text-rose-600">• {{ $csvError }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @error('csv_file')
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3">
                            <p class="text-sm text-rose-600">{{ $message }}</p>
                        </div>
                    @enderror

                    {{-- Upload form --}}
                    <form
                        method="POST"
                        action="{{ route('teacher.questions.import', $quiz) }}"
                        enctype="multipart/form-data"
                        id="csv-import-form"
                    >
                        @csrf

                        <div
                            class="relative flex flex-col items-center justify-center rounded-2xl border-2 border-dashed px-6 py-10 text-center transition"
                            :class="dragging ? 'border-sky-400 bg-sky-50' : 'border-slate-300 bg-slate-50 hover:border-sky-400 hover:bg-sky-50/50'"
                            @dragover.prevent="dragging = true"
                            @dragleave.prevent="dragging = false"
                            @drop.prevent="
                                dragging = false;
                                const files = $event.dataTransfer.files;
                                if (files.length) {
                                    $refs.csvInput.files = files;
                                    $refs.fileLabel.textContent = files[0].name;
                                }
                            "
                        >
                            <svg class="mb-3 h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                            <p class="text-sm font-medium text-slate-700">Drag & drop your CSV here</p>
                            <p class="mt-1 text-xs text-slate-500">or click to browse</p>
                            <p x-ref="fileLabel" class="mt-2 text-xs font-semibold text-sky-600"></p>
                            <input
                                x-ref="csvInput"
                                id="csv_file"
                                type="file"
                                name="csv_file"
                                accept=".csv,text/csv"
                                class="absolute inset-0 cursor-pointer opacity-0"
                                @change="$refs.fileLabel.textContent = $event.target.files[0]?.name ?? ''"
                            >
                        </div>

                        <button
                            type="submit"
                            class="mt-4 w-full rounded-2xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 active:scale-[0.98]"
                        >
                            Import Questions
                        </button>
                    </form>

                    {{-- Format Guide --}}
                    <details class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <summary class="cursor-pointer text-sm font-semibold text-slate-700">CSV Format Guide</summary>
                        <div class="mt-4 space-y-3">
                            <p class="text-xs text-slate-600">Your CSV must have a header row with exactly these columns (in order):</p>
                            <div class="overflow-x-auto rounded-xl">
                                <table class="w-full text-xs">
                                    <thead class="bg-slate-200 text-slate-700">
                                        <tr>
                                            <th class="px-3 py-2 text-left font-semibold">Column</th>
                                            <th class="px-3 py-2 text-left font-semibold">Type</th>
                                            <th class="px-3 py-2 text-left font-semibold">Rules</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 bg-white">
                                        <tr>
                                            <td class="px-3 py-2 font-mono font-semibold text-sky-700">question_text</td>
                                            <td class="px-3 py-2 text-slate-600">string</td>
                                            <td class="px-3 py-2 text-slate-500">Required, non-empty</td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-mono font-semibold text-sky-700">marks</td>
                                            <td class="px-3 py-2 text-slate-600">integer</td>
                                            <td class="px-3 py-2 text-slate-500">Required, ≥ 1</td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-mono font-semibold text-sky-700">options</td>
                                            <td class="px-3 py-2 text-slate-600">string</td>
                                            <td class="px-3 py-2 text-slate-500">Pipe-separated (|), 2–6 values, each non-empty</td>
                                        </tr>
                                        <tr>
                                            <td class="px-3 py-2 font-mono font-semibold text-sky-700">correct_index</td>
                                            <td class="px-3 py-2 text-slate-600">integer</td>
                                            <td class="px-3 py-2 text-slate-500">1-based position of the correct option</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <p class="text-xs font-semibold text-slate-700">Sample CSV:</p>
                            <pre class="overflow-x-auto rounded-xl bg-slate-900 px-4 py-3 text-xs text-emerald-300 leading-relaxed">question_text,marks,options,correct_index
"Which planet is known as the Red Planet?",1,"Earth|Mars|Venus|Jupiter",2
"Water boils at what temperature at sea level?",2,"80°C|100°C|120°C",2
"What gas do plants absorb from the atmosphere?",1,"Oxygen|Nitrogen|Carbon Dioxide",3</pre>
                        </div>
                    </details>
                </div>
            </div>
        </div>

        {{-- Questions List --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Questions</h2>
                <span class="text-sm text-slate-500">{{ $quiz->questions->count() }} total</span>
            </div>

            <div class="mt-6 space-y-6">
                @forelse ($quiz->questions as $question)
                    <div class="rounded-2xl border border-slate-200 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-slate-400">Question {{ $loop->iteration }}</p>
                                <p class="mt-2 font-semibold text-slate-900">{{ $question->question_text }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $question->marks }} marks | order {{ $question->order }}</p>
                            </div>
                            <form method="POST" action="{{ route('teacher.questions.destroy', $question) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white" onclick="return confirm('Delete this question?')">Delete</button>
                            </form>
                        </div>

                        <div class="mt-4 space-y-2">
                            @foreach ($question->options as $option)
                                <div class="rounded-2xl {{ $option->is_correct ? 'border border-emerald-200 bg-emerald-50' : 'bg-slate-50' }} px-4 py-3 text-sm text-slate-700">
                                    {{ $option->option_text }}
                                    @if ($option->is_correct)
                                        <span class="ml-2 text-xs font-semibold text-emerald-600">✓ Correct</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <details class="mt-4 rounded-2xl bg-slate-50 p-4">
                            <summary class="cursor-pointer text-sm font-semibold text-slate-700">Edit this question</summary>

                            <form method="POST" action="{{ route('teacher.questions.update', $question) }}" class="mt-4 space-y-4">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Question Text</label>
                                    <textarea name="question_text" rows="3" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">{{ $question->question_text }}</textarea>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">Marks</label>
                                        <input name="marks" type="number" min="1" value="{{ $question->marks }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">Order</label>
                                        <input name="order" type="number" min="1" value="{{ $question->order }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    @foreach ($question->options as $option)
                                        <div class="flex items-center gap-3 rounded-2xl border border-slate-200 p-4">
                                            <input name="options[{{ $loop->index }}][option_text]" value="{{ $option->option_text }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
                                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                                <input type="hidden" name="options[{{ $loop->index }}][is_correct]" value="0">
                                                <input type="checkbox" name="options[{{ $loop->index }}][is_correct]" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked($option->is_correct)>
                                                Correct
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <button class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Update Question</button>
                            </form>
                        </details>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center text-slate-500">
                        No questions yet. Add the first one from the form on the left, or import via CSV.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
