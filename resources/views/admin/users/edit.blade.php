<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit User</h1>
            <p class="mt-1 text-sm text-slate-500">Update user details, role, or access status.</p>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @method('PATCH')
        @include('admin.users.form', ['user' => $user])

        <div class="mt-8 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="rounded-full border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-700">Cancel</a>
            <button class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white">Update User</button>
        </div>
    </form>
</x-app-layout>
