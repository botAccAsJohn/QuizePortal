<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'QuizPortal') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen flex">

            {{-- Left branding panel (hidden on mobile) --}}
            <div class="hidden lg:flex lg:w-1/2 flex-col items-center justify-center bg-gradient-to-br from-sky-600 via-sky-700 to-slate-800 relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/5 rounded-full"></div>
                <div class="absolute -bottom-32 -right-32 w-[500px] h-[500px] bg-white/5 rounded-full"></div>
                <div class="absolute top-1/3 right-12 w-48 h-48 bg-sky-400/10 rounded-full"></div>

                <div class="relative z-10 text-center px-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-3xl bg-white/15 backdrop-blur mb-8 shadow-xl">
                        <svg class="w-10 h-10 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                        </svg>
                    </div>

                    <h1 class="text-4xl font-bold text-white tracking-tight">QuizPortal</h1>
                    <p class="mt-4 text-sky-100/80 text-lg leading-relaxed max-w-sm mx-auto">
                        Create, manage, and take quizzes — all in one place.
                    </p>

                    <div class="mt-12 grid grid-cols-3 gap-6 text-center">
                        <div>
                            <p class="text-3xl font-bold text-white">∞</p>
                            <p class="text-xs text-sky-200 mt-1 uppercase tracking-widest">Quizzes</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">3</p>
                            <p class="text-xs text-sky-200 mt-1 uppercase tracking-widest">Roles</p>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-white">🏆</p>
                            <p class="text-xs text-sky-200 mt-1 uppercase tracking-widest">Leaderboards</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right form panel --}}
            <div class="flex w-full lg:w-1/2 flex-col items-center justify-center bg-slate-50 px-6 py-12 sm:px-10">
                {{-- Mobile logo --}}
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-sky-600 mb-4 shadow-md">
                        <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">QuizPortal</h2>
                </div>

                <div class="w-full max-w-md">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-slate-400">
                        &copy; {{ date('Y') }} QuizPortal. All rights reserved.
                    </p>
                </div>
            </div>

        </div>
    </body>
</html>
