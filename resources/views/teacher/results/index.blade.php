<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Quiz Results</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $quiz->title }} attempt summary.</p>
        </div>
    </x-slot>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="pb-3">Student</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Score</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Submitted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($attempts as $attempt)
                        <tr>
                            <td class="py-4 font-medium text-slate-900">{{ $attempt->user->name }}</td>
                            <td class="py-4 text-slate-600">{{ $attempt->user->email }}</td>
                            <td class="py-4 text-slate-600">{{ $attempt->score ?? '-' }} / {{ $attempt->total_marks }}</td>
                            <td class="py-4 text-slate-600">{{ ucfirst(str_replace('_', ' ', $attempt->status)) }}</td>
                            <td class="py-4 text-slate-600">{{ $attempt->submitted_at?->format('d M Y, h:i A') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">No attempts recorded for this quiz yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $attempts->links() }}
        </div>
    </div>
</x-app-layout>
