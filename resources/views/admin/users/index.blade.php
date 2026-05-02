<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Users</h1>
                <p class="mt-1 text-sm text-slate-500">Manage admins, teachers, and students.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-sky-700">Create User</a>
        </div>
    </x-slot>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <form method="GET" class="mb-6 flex flex-col gap-4 sm:flex-row">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search users by name or email" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
            <button class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white">Search</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="pb-3">Name</th>
                        <th class="pb-3">Email</th>
                        <th class="pb-3">Role</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="py-4 font-medium text-slate-900">{{ $user->name }}</td>
                            <td class="py-4 text-slate-600">{{ $user->email }}</td>
                            <td class="py-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-700">
                                    {{ $user->getRoleNames()->first() ?? 'none' }}
                                </span>
                            </td>
                            <td class="py-4">
                                <span class="{{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="rounded-full border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-full bg-rose-600 px-4 py-2 text-xs font-semibold text-white" onclick="return confirm('Delete this user?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
