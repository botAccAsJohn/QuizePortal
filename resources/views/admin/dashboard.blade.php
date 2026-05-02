<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">System-wide activity across users, quizzes, and attempts.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-4">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total Users</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalUsers }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total Quizzes</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalQuizzes }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Attempts Today</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $attemptsToday }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pass Rate</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $passRate }}%</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Latest Users</h2>
            <div class="mt-4 space-y-4">
                @forelse ($latestUsers as $user)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                        <div>
                            <p class="font-medium text-slate-900">{{ $user->name }}</p>
                            <p class="text-sm text-slate-500">{{ $user->email }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-700">
                            {{ $user->getRoleNames()->first() ?? 'none' }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No users found yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Recent Attempts</h2>
            <div class="mt-4 space-y-4">
                @forelse ($recentAttempts as $attempt)
                    <div class="rounded-2xl border border-slate-100 px-4 py-3">
                        <p class="font-medium text-slate-900">{{ $attempt->user->name }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $attempt->quiz->title }}</p>
                        <p class="mt-1 text-sm text-slate-500">Status: {{ str_replace('_', ' ', $attempt->status) }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No attempts recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
