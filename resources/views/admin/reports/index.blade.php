<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Reports</h1>
            <p class="mt-1 text-sm text-slate-500">High-level analytics for adoption and performance.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-4">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Students</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalStudents }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Teachers</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $totalTeachers }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Completed Attempts</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $completedAttempts }}</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Average Score</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $averageScore }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Attempt Trends</h2>
            <div class="mt-4 space-y-3">
                @forelse ($attemptTrends as $trend)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                        <span class="text-sm text-slate-600">{{ $trend->attempt_date }}</span>
                        <span class="text-sm font-semibold text-slate-900">{{ $trend->total }} attempts</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No attempt data available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Top Quizzes</h2>
            <div class="mt-4 space-y-3">
                @forelse ($topQuizzes as $quiz)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3">
                        <span class="font-medium text-slate-900">{{ $quiz->title }}</span>
                        <span class="text-sm text-slate-600">{{ $quiz->attempts_count }} attempts</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No quizzes tracked yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
