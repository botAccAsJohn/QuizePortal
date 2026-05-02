@php
    $user = auth()->user();
    $role = $user->getRoleNames()->first();
    $dashboardRoute = $user->hasRole('admin')
        ? route('admin.dashboard')
        : ($user->hasRole('teacher') ? route('teacher.dashboard') : route('student.dashboard'));
@endphp

<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ $dashboardRoute }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-600 text-sm font-bold text-white">QP</div>
                    <div>
                        <div class="text-sm font-semibold text-slate-900">QuizPortal</div>
                        <div class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ $role }}</div>
                    </div>
                </a>

                <div class="hidden items-center gap-2 md:flex">
                    <a href="{{ $dashboardRoute }}" class="{{ request()->routeIs('*.dashboard') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">
                        Dashboard
                    </a>

                    @if ($user->hasRole('admin'))
                        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">Users</a>
                        <a href="{{ route('admin.quizzes.index') }}" class="{{ request()->routeIs('admin.quizzes.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">Quizzes</a>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">Categories</a>
                        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">Reports</a>
                    @elseif ($user->hasAnyRole(['teacher', 'admin']))
                        <a href="{{ route('teacher.quizzes.index') }}" class="{{ request()->routeIs('teacher.quizzes.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">My Quizzes</a>
                    @endif

                    @if ($user->hasRole('student'))
                        <a href="{{ route('student.quizzes.index') }}" class="{{ request()->routeIs('student.quizzes.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">Available Quizzes</a>
                        <a href="{{ route('student.history.index') }}" class="{{ request()->routeIs('student.history.*') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }} rounded-full px-4 py-2 text-sm font-medium">History</a>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <a href="{{ route('profile.edit') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:border-slate-300 hover:text-slate-900">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">Log Out</button>
                </form>
            </div>

            <button @click="open = !open" class="inline-flex items-center rounded-lg border border-slate-200 p-2 text-slate-600 md:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-200 bg-white md:hidden">
        <div class="space-y-1 px-4 py-4">
            <a href="{{ $dashboardRoute }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Dashboard</a>

            @if ($user->hasRole('admin'))
                <a href="{{ route('admin.users.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Users</a>
                <a href="{{ route('admin.quizzes.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Quizzes</a>
                <a href="{{ route('admin.categories.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Categories</a>
                <a href="{{ route('admin.reports.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Reports</a>
            @elseif ($user->hasAnyRole(['teacher', 'admin']))
                <a href="{{ route('teacher.quizzes.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">My Quizzes</a>
            @endif

            @if ($user->hasRole('student'))
                <a href="{{ route('student.quizzes.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Available Quizzes</a>
                <a href="{{ route('student.history.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">History</a>
            @endif

            <a href="{{ route('profile.edit') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-xl bg-sky-600 px-4 py-3 text-left text-sm font-semibold text-white">Log Out</button>
            </form>
        </div>
    </div>
</nav>
