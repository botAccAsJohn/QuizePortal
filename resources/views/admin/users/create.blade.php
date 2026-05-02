<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Create User</h1>
            <p class="mt-1 text-sm text-slate-500">Add a new admin, teacher, or student account.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('admin.users.store') }}" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @include('admin.users.form', ['user' => new \App\Models\User()])

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">Cancel</a>
            <button class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Create User</button>
        </div>
    </form>
</x-app-layout>
