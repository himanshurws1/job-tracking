<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'AI Job Matching Platform') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-slate-950 text-white">
        <main class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(251,146,60,0.2),_transparent_30%),linear-gradient(135deg,_#020617,_#0f172a_55%,_#1e293b)]">
            <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-8 lg:px-10">
                <header class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-orange-300">AI Job Matching Platform</p>
                    </div>

                    @if (Route::has('login'))
                        <div class="flex gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-full bg-white px-5 py-2 text-sm font-semibold text-slate-900">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-full border border-white/20 px-5 py-2 text-sm font-semibold text-white">Login</a>
                                <a href="{{ route('register') }}" class="rounded-full bg-orange-500 px-5 py-2 text-sm font-semibold text-white">Register</a>
                            @endauth
                        </div>
                    @endif
                </header>

                <section class="grid flex-1 items-center gap-12 py-16 lg:grid-cols-[1.1fr,0.9fr]">
                    <div>
                        <p class="inline-flex rounded-full border border-orange-400/30 bg-orange-400/10 px-4 py-2 text-sm text-orange-200">
                            Search less. Prepare smarter. Apply faster.
                        </p>
                        <h1 class="mt-6 max-w-4xl text-5xl font-black tracking-tight text-white md:text-7xl">
                            A complete career ecosystem for jobs, resumes, and preparation.
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                            Users do not chase jobs manually. The platform understands their profile, matches roles, drafts applications, and opens a preparation hub for TCS, Banking, SSC, and more.
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <div class="rounded-3xl bg-white/10 px-5 py-4 backdrop-blur">
                                <p class="text-sm text-slate-300">Smart profile</p>
                                <p class="mt-2 text-xl font-semibold">Resume + manual input</p>
                            </div>
                            <div class="rounded-3xl bg-white/10 px-5 py-4 backdrop-blur">
                                <p class="text-sm text-slate-300">Job matching</p>
                                <p class="mt-2 text-xl font-semibold">Score-based recommendations</p>
                            </div>
                            <div class="rounded-3xl bg-white/10 px-5 py-4 backdrop-blur">
                                <p class="text-sm text-slate-300">Preparation hub</p>
                                <p class="mt-2 text-xl font-semibold">Mock tests + readiness</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[2rem] border border-white/10 bg-white/10 p-6 shadow-2xl backdrop-blur">
                        <div class="rounded-[1.5rem] bg-slate-950/80 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm text-slate-400">Live MVP flow</p>
                                    <h2 class="text-2xl font-bold">Preparation-first job matching</h2>
                                </div>
                                <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-sm font-semibold text-emerald-300">MVP</span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="rounded-2xl bg-slate-900 p-4">
                                    <p class="text-sm text-slate-400">1. Build profile</p>
                                    <p class="mt-1 font-semibold">Add skills manually or upload resume and paste extracted text.</p>
                                </div>
                                <div class="rounded-2xl bg-slate-900 p-4">
                                    <p class="text-sm text-slate-400">2. Match jobs</p>
                                    <p class="mt-1 font-semibold">See highest-fit roles with match score and relevant skills.</p>
                                </div>
                                <div class="rounded-2xl bg-slate-900 p-4">
                                    <p class="text-sm text-slate-400">3. Prepare and apply</p>
                                    <p class="mt-1 font-semibold">Take mock tests, review weak areas, then generate tailored drafts.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </body>
</html>
