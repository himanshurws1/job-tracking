<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Preparation Profile</h2>
            <p class="mt-1 text-sm text-slate-500">This profile powers job matching, application drafts, and readiness suggestions.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-[1.1fr,0.9fr] lg:px-8">
            <form method="POST" action="{{ route('candidate-profile.update') }}" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                @csrf
                @method('PUT')

                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <x-input-label for="phone" value="Phone" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $profile->phone)" />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>
                    <div>
                        <x-input-label for="location" value="Location" />
                        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $profile->location)" />
                        <x-input-error class="mt-2" :messages="$errors->get('location')" />
                    </div>
                </div>

                <div class="mt-5">
                    <x-input-label for="skills" value="Skills" />
                    <textarea id="skills" name="skills" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('skills', implode(', ', $profile->skills ?? [])) }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Separate skills with commas or new lines.</p>
                </div>

                <div class="mt-5">
                    <x-input-label for="education" value="Education" />
                    <textarea id="education" name="education" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('education', $profile->education) }}</textarea>
                </div>

                <div class="mt-5">
                    <x-input-label for="experience_summary" value="Experience Summary" />
                    <textarea id="experience_summary" name="experience_summary" rows="4" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('experience_summary', $profile->experience_summary) }}</textarea>
                </div>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <x-input-label for="total_experience_years" value="Total Experience Years" />
                        <x-text-input id="total_experience_years" name="total_experience_years" type="number" min="0" max="50" class="mt-1 block w-full" :value="old('total_experience_years', $profile->total_experience_years)" />
                    </div>
                    <div>
                        <x-input-label for="preferred_job_type" value="Preferred Job Type" />
                        <x-text-input id="preferred_job_type" name="preferred_job_type" type="text" class="mt-1 block w-full" :value="old('preferred_job_type', $profile->preferred_job_type)" />
                    </div>
                </div>

                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    <div>
                        <x-input-label for="target_companies" value="Target Companies" />
                        <textarea id="target_companies" name="target_companies" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('target_companies', implode(', ', $profile->target_companies ?? [])) }}</textarea>
                    </div>
                    <div>
                        <x-input-label for="preferred_domains" value="Preferred Domains" />
                        <textarea id="preferred_domains" name="preferred_domains" rows="3" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('preferred_domains', implode(', ', $profile->preferred_domains ?? [])) }}</textarea>
                    </div>
                </div>

                <div class="mt-5 grid gap-5">
                    <div>
                        <x-input-label for="resume" value="Resume Upload" />
                        <input id="resume" name="resume" type="file" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700" />
                        @if ($profile->resume_path)
                            <p class="mt-2 text-xs text-slate-500">Current file: {{ $profile->resume_path }}</p>
                        @endif
                    </div>

                    <div>
                        <x-input-label for="resume_text" value="Resume Text For Basic Parsing" />
                        <textarea id="resume_text" name="resume_text" rows="6" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500">{{ old('resume_text', $profile->resume_text) }}</textarea>
                        <label class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="auto_parse_resume" value="1" class="rounded border-slate-300 text-orange-500 focus:ring-orange-500" @checked(old('auto_parse_resume', $profile->is_resume_parsed))>
                            Run basic parsing on resume text
                        </label>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <x-primary-button>Save profile</x-primary-button>
                    <p class="text-sm text-slate-500">Next: go to Jobs and review the best matches.</p>
                </div>
            </form>

            <div class="space-y-6">
                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Profile health</h3>
                    <p class="mt-2 text-sm text-slate-500">Current completion: {{ $profile->completionScore() }}%</p>
                    <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-orange-500" style="width: {{ $profile->completionScore() }}%"></div>
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Parser summary</h3>
                    <p class="mt-3 text-sm text-slate-600">{{ $profile->ai_summary ?: 'Resume parsing summary will appear here after you save with resume text parsing enabled.' }}</p>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">What this powers</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-600">
                        <li>Better skill-based job matches</li>
                        <li>Tailored resume and cover-letter drafts</li>
                        <li>Preparation recommendations by company or exam</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
