<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>QuizPortal</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-white">
        <div class="relative isolate overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.35),_transparent_35%),radial-gradient(circle_at_bottom_right,_rgba(59,130,246,0.2),_transparent_30%)]"></div>
            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-10 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-500 text-lg font-bold">QP</div>
                        <div>
                            <div class="text-lg font-semibold">QuizPortal</div>
                            <div class="text-sm text-slate-300">Laravel 12 quiz and examination platform</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="rounded-full border border-white/20 px-5 py-2 text-sm font-medium text-white transition hover:border-white/40">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-sky-500 px-5 py-2 text-sm font-semibold text-white transition hover:bg-sky-400">Register</a>
                    </div>
                </div>

                <div class="grid flex-1 items-center gap-12 py-16 lg:grid-cols-[1.2fr_0.8fr]">
                    <div>
                        <p class="mb-4 inline-flex rounded-full border border-sky-400/30 bg-sky-400/10 px-4 py-2 text-sm text-sky-200">
                            Admin, teacher, and student dashboards in one platform
                        </p>
                        <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-white sm:text-6xl">
                            Create, assign, and evaluate quizzes without leaving your Laravel stack.
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                            QuizPortal gives teachers a clean workflow for quiz creation, students a timed test experience with instant results, and admins a full view of users, categories, and analytics.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">Create student account</a>
                            <a href="{{ route('login') }}" class="rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-white transition hover:border-white/40">Access dashboard</a>
                        </div>
                    </div>

                    <div class="grid gap-4 rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
                            <h2 class="text-lg font-semibold">What’s included</h2>
                            <ul class="mt-4 space-y-3 text-sm text-slate-300">
                                <li>Role-based access with admin, teacher, and student experiences</li>
                                <li>Quiz builder with MCQ options, schedules, pass marks, and publish control</li>
                                <li>Timed attempts, auto grading, results review, and leaderboards</li>
                                <li>Assignment flow for targeting quizzes to selected students</li>
                            </ul>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <div class="text-3xl font-bold text-sky-300">12</div>
                                <div class="mt-2 text-sm text-slate-300">Built on Laravel 12</div>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <div class="text-3xl font-bold text-sky-300">3</div>
                                <div class="mt-2 text-sm text-slate-300">Role-specific dashboards</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
