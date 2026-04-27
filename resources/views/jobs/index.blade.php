<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Matched Jobs</h2>
            <p class="mt-1 text-sm text-slate-500">Jobs are sorted by your current profile fit.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (! $profile)
                <div class="mb-6 rounded-3xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                    Complete your profile first so the matching engine can score jobs properly.
                </div>
            @else
                <div class="mb-6 flex flex-col gap-4 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">Auto job feed</p>
                        <p class="mt-1 text-sm text-slate-600">Jobs are being pulled from external APIs based on your current profile.</p>
                    </div>
                    <form method="POST" action="{{ route('jobs.refresh') }}">
                        @csrf
                        <button class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white">Refresh jobs from API</button>
                    </form>
                </div>
            @endif

            <div class="grid gap-5">
                @forelse ($matchedJobs as $item)
                    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">{{ $item['job']->sector ?: 'Private' }}</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $item['job']->title }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $item['job']->company }} | {{ $item['job']->location ?: 'Flexible' }} | {{ $item['job']->employment_type ?: 'Open role' }}</p>
                                <p class="mt-1 text-xs font-medium uppercase tracking-[0.2em] text-slate-400">Source: {{ strtoupper($item['job']->source) }}</p>
                                <p class="mt-4 max-w-3xl text-sm leading-7 text-slate-600">{{ $item['job']->description }}</p>
                            </div>
                            <div class="rounded-3xl bg-emerald-50 px-5 py-4 text-center text-emerald-700">
                                <p class="text-sm font-medium">Match score</p>
                                <p class="mt-2 text-4xl font-black">{{ $item['score'] }}%</p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($item['job']->skills_required ?? [] as $skill)
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $skill }}</span>
                            @endforeach
                        </div>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="{{ route('jobs.show', $item['job']) }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">View details</a>
                            <a href="{{ route('jobs.apply', $item['job']) }}" class="rounded-full bg-emerald-600 px-5 py-2 text-sm font-semibold text-white">Apply now</a>
                            <a href="{{ route('preparation.index') }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Prepare for this job</a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                        No jobs available yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
