<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Leaderboard</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $quiz->title }} top performers.</p>
        </div>
    </x-slot>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <div class="space-y-4">
            @forelse ($leaders as $leader)
                <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-4">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-sm font-bold text-white">{{ $loop->iteration }}</div>
                        <div>
                            <p class="font-semibold text-slate-900">{{ $leader->user->name }}</p>
                            <p class="text-sm text-slate-500">First qualifying submission: {{ \Carbon\Carbon::parse($leader->first_submission)->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-lg font-bold text-slate-900">{{ $leader->best_score }}</p>
                        <p class="text-xs uppercase tracking-wide text-slate-400">Best Score</p>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center text-slate-500">
                    No completed attempts have been ranked for this quiz yet.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
