@php
    $selectedRole = old('role', $user->getRoleNames()->first() ?? 'student');
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Full Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email Address</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="mb-2 block text-sm font-medium text-slate-700">Role</label>
        <select id="role" name="role" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
            @foreach (['admin', 'teacher', 'student'] as $role)
                <option value="{{ $role }}" @selected($selectedRole === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
        @error('role') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-end">
        <label class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500" @checked(old('is_active', $user->is_active ?? true))>
            Active account
        </label>
        @error('is_active') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">{{ $user->exists ? 'New Password' : 'Password' }}</label>
        <input id="password" name="password" type="password" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
        @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Confirm Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-2xl border-slate-300 focus:border-sky-500 focus:ring-sky-500">
    </div>
</div>
