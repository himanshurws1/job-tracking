<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Applications</h2>
            <p class="mt-1 text-sm text-slate-500">Review every generated application draft and track how many jobs you have already applied for.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-3xl bg-slate-900 p-6 text-white shadow-lg">
                    <p class="text-sm text-slate-300">Total applications</p>
                    <p class="mt-3 text-4xl font-bold">{{ $stats['total'] }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Ready for review</p>
                    <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['ready_for_review'] }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Submitted</p>
                    <p class="mt-3 text-4xl font-bold text-slate-900">{{ $stats['submitted'] }}</p>
                </div>
            </div>

            <div class="mt-6 grid gap-5">
                @forelse ($applications as $application)
                    <article class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</p>
                                <h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $application->jobListing?->title }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $application->jobListing?->company }} | Match {{ $application->match_score }}%</p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                @if ($application->jobListing)
                                    <a href="{{ route('jobs.apply', $application->jobListing) }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Review application</a>
                                @endif
                                @if ($application->status === 'submitted' && $application->hasGeneratedResume())
                                    <a href="{{ route('applications.resume', $application) }}" target="_blank" class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700">View updated resume PDF</a>
                                @endif
                                <a href="{{ route('jobs.index') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Find more jobs</a>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-5 xl:grid-cols-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Resume draft</p>
                                <pre class="mt-3 whitespace-pre-wrap rounded-2xl bg-slate-950 p-4 text-sm leading-7 text-slate-100">{{ $application->tailored_resume }}</pre>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Cover letter</p>
                                <pre class="mt-3 whitespace-pre-wrap rounded-2xl bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $application->cover_letter }}</pre>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                        No applications yet. Go to Jobs and click Apply now.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
