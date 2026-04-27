<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Preparation Hub</h2>
            <p class="mt-1 text-sm text-slate-500">Train for company roles and government exams from the same dashboard.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.15fr,0.85fr] lg:px-8">
            <section class="space-y-5">
                @foreach ($tracks as $track)
                    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">{{ $track->category }}</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $track->title }}</h3>
                                <p class="mt-3 text-sm leading-7 text-slate-600">{{ $track->description }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">{{ $track->tests->count() }} tests</span>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($track->readiness_tips ?? [] as $tip)
                                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $tip }}</span>
                            @endforeach
                        </div>

                        <div class="mt-6 grid gap-3">
                            @foreach ($track->tests as $test)
                                <div class="rounded-2xl border border-slate-200 p-4">
                                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $test->title }}</p>
                                            <p class="text-sm text-slate-500">{{ ucfirst($test->type) }} • {{ ucfirst($test->difficulty) }} • {{ $test->duration_minutes }} mins</p>
                                        </div>
                                        <a href="{{ route('preparation.tests.show', $test) }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Start mock test</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-xl font-semibold text-slate-900">Recent attempts</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($attempts as $attempt)
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="font-semibold text-slate-900">{{ $attempt->test?->title }}</p>
                            <p class="text-sm text-slate-500">{{ $attempt->test?->track?->title }}</p>
                            <p class="mt-2 text-sm font-medium text-emerald-700">Score {{ $attempt->score }}%</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No attempts yet. Start with a short aptitude or reasoning mock.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
