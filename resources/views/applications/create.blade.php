<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-orange-600">Application review</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ $jobListing->title }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $jobListing->company }} | {{ $jobListing->location ?: 'Flexible' }}</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.95fr,1.05fr] lg:px-8">
            <section class="space-y-6">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Your resume PDF</h3>
                            <p class="mt-1 text-sm text-slate-500">This is the uploaded resume from your profile.</p>
                        </div>
                        @if ($profile->resume_path)
                            <a href="{{ route('candidate-profile.resume') }}" target="_blank" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Open resume</a>
                        @endif
                    </div>

                    @if ($profile->resume_path && $resumeIsPdf)
                        <iframe src="{{ route('candidate-profile.resume') }}" class="mt-5 h-[700px] w-full rounded-2xl border border-slate-200"></iframe>
                    @elseif ($profile->resume_path)
                        <div class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-sm text-slate-600">
                            Resume file is uploaded, but PDF preview works best with `.pdf` files. Open the file using the button above.
                        </div>
                    @else
                        <div class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-sm text-slate-600">
                            No resume file uploaded yet. Add a PDF in your profile if you want in-app preview here.
                        </div>
                    @endif
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Job alignment</h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @forelse ($missingSkills as $skill)
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ $skill }}</span>
                        @empty
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">No major skill gaps detected</span>
                        @endforelse
                    </div>
                    <p class="mt-4 text-sm text-slate-600">
                        Draft source:
                        @if ($draftSource === 'gemini')
                            Gemini polished this resume for the current job description.
                        @elseif ($draftSource === 'fallback')
                            Gemini key/config was unavailable, so a local fallback draft was prepared.
                        @else
                            Existing draft loaded for review.
                        @endif
                    </p>
                    <p class="mt-3 text-sm text-slate-600">Submit karne par isi polished text se ek updated resume PDF generate hoga.</p>
                </div>
            </section>

            <form method="POST" action="{{ route('jobs.apply.submit', $jobListing) }}" class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf

                <div>
                    <h3 class="text-xl font-semibold text-slate-900">AI-polished resume</h3>
                    <p class="mt-1 text-sm text-slate-500">Review and edit before submitting.</p>
                    <textarea name="tailored_resume" rows="18" class="mt-4 block w-full rounded-2xl border-slate-300 bg-slate-950 p-4 text-sm leading-7 text-slate-100 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('tailored_resume', $application->tailored_resume) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('tailored_resume')" />
                </div>

                <div class="mt-6">
                    <h3 class="text-xl font-semibold text-slate-900">Cover letter</h3>
                    <textarea name="cover_letter" rows="12" class="mt-4 block w-full rounded-2xl border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('cover_letter', $application->cover_letter) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('cover_letter')" />
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <x-primary-button>Submit application</x-primary-button>
                    <a href="{{ route('jobs.show', $jobListing) }}" class="rounded-full border border-slate-200 px-5 py-2 text-sm font-semibold text-slate-700">Back to job</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
