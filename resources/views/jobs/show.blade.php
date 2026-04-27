<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">{{ $jobListing->company }}</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ $jobListing->title }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $jobListing->location ?: 'Flexible' }} | {{ $jobListing->employment_type ?: 'Open role' }}</p>
            <p class="mt-1 text-xs font-medium uppercase tracking-[0.2em] text-slate-400">Source {{ strtoupper($jobListing->source) }}</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.1fr,0.9fr] lg:px-8">
            <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-xl font-semibold text-slate-900">Role overview</h3>
                <p class="mt-4 text-sm leading-7 text-slate-600">{{ $jobListing->description }}</p>

                <h4 class="mt-6 text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Required skills</h4>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($jobListing->skills_required ?? [] as $skill)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $skill }}</span>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('jobs.apply', $jobListing) }}" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white">Apply now</a>
                    <a href="{{ route('applications.index') }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">View my applications</a>
                    <a href="{{ route('preparation.index') }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Open preparation hub</a>
                </div>
            </section>

            <section class="space-y-6">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <p class="text-sm text-slate-500">Your current fit</p>
                    <p class="mt-2 text-5xl font-black text-emerald-700">{{ $matchScore }}%</p>
                    <p class="mt-3 text-sm text-slate-600">Improve this score by updating your profile skills and experience summary.</p>
                </div>

                @if ($application)
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-600">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</p>
                        <h3 class="text-xl font-semibold text-slate-900">Tailored resume draft</h3>
                        <pre class="mt-4 whitespace-pre-wrap rounded-2xl bg-slate-950 p-4 text-sm leading-7 text-slate-100">{{ $application->tailored_resume }}</pre>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-xl font-semibold text-slate-900">Cover letter draft</h3>
                        <pre class="mt-4 whitespace-pre-wrap rounded-2xl bg-slate-50 p-4 text-sm leading-7 text-slate-700">{{ $application->cover_letter }}</pre>
                    </div>
                @else
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">
                        Click Apply now to generate your resume draft and cover letter for this job.
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
