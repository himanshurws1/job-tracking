<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">Career command center</p>
            <h2 class="text-3xl font-bold text-slate-900">Dashboard</h2>
            <p class="text-sm text-slate-600">See your profile readiness, best-fit jobs, applications, and preparation progress in one place.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-3xl bg-slate-900 p-6 text-white shadow-lg">
                    <p class="text-sm text-slate-300">Profile completion</p>
                    <p class="mt-3 text-4xl font-bold">{{ $stats['profile_completion'] }}%</p>
                    <p class="mt-2 text-sm text-slate-300">Better profile = better matching and better AI drafts.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Recommended jobs</p>
                    <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['recommended_jobs'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Top matches sorted by your current skills.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Applications</p>
                    <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['applications'] }}</p>
                    <p class="mt-2 text-sm text-slate-500">Every generated application is tracked here.</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Average mock score</p>
                    <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['avg_test_score'] }}%</p>
                    <p class="mt-2 text-sm text-slate-500">Track your readiness using mock attempts.</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1.2fr,0.8fr]">
                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Recommended jobs</h3>
                            <p class="text-sm text-slate-500">Highest match score first.</p>
                        </div>
                        <a href="{{ route('jobs.index') }}" class="text-sm font-semibold text-orange-600">See all jobs</a>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse ($matchedJobs as $item)
                            <article class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                    <div>
                                        <h4 class="text-lg font-semibold text-slate-900">{{ $item['job']->title }}</h4>
                                        <p class="text-sm text-slate-500">{{ $item['job']->company }} | {{ $item['job']->location ?: 'Flexible' }}</p>
                                    </div>
                                    <div class="inline-flex rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">
                                        Match {{ $item['score'] }}%
                                    </div>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($item['job']->skills_required ?? [] as $skill)
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">{{ $skill }}</span>
                                    @endforeach
                                </div>
                                <div class="mt-4 flex flex-wrap gap-3">
                                    <a href="{{ route('jobs.show', $item['job']) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">View job</a>
                                    <a href="{{ route('jobs.apply', $item['job']) }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Apply now</a>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">
                                Complete your candidate profile to unlock job matching.
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-semibold text-slate-900">Quick actions</h3>
                                <p class="text-sm text-slate-500">Keep momentum going.</p>
                            </div>
                        </div>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('candidate-profile.edit') }}" class="rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white">Update profile</a>
                            <a href="{{ route('jobs.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700">Review job matches</a>
                            <a href="{{ route('applications.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700">See applied jobs</a>
                            <a href="{{ route('preparation.index') }}" class="rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700">Start a mock test</a>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-xl font-semibold text-slate-900">Recent applications</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($applications as $application)
                                <div class="rounded-2xl bg-slate-50 p-4">
                                    <p class="font-semibold text-slate-900">{{ $application->jobListing?->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $application->jobListing?->company }} | {{ ucfirst(str_replace('_', ' ', $application->status)) }}</p>
                                    <p class="mt-2 text-sm font-medium text-emerald-700">Match {{ $application->match_score }}%</p>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">No applications yet. Click Apply now on any matched job.</p>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>

            <div class="grid gap-6 xl:grid-cols-2">
                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Preparation hub</h3>
                    <div class="mt-4 space-y-4">
                        @foreach ($preparationTracks as $track)
                            <div class="rounded-2xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $track->title }}</p>
                                        <p class="text-sm text-slate-500">{{ $track->description }}</p>
                                    </div>
                                    <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">{{ $track->tests_count }} tests</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Recent test attempts</h3>
                    <div class="mt-4 space-y-3">
                        @forelse ($recentAttempts as $attempt)
                            <div class="rounded-2xl bg-slate-50 p-4">
                                <p class="font-semibold text-slate-900">{{ $attempt->test?->title }}</p>
                                <p class="text-sm text-slate-500">{{ optional($attempt->completed_at)->diffForHumans() }}</p>
                                <p class="mt-2 text-sm font-medium text-slate-700">Score {{ $attempt->score }}%</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No mock attempts yet. Try one from the preparation hub.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
