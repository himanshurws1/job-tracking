<?php

namespace App\Http\Controllers;

use App\Models\CandidateProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidateProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $profile = $request->user()->candidateProfile ?? new CandidateProfile();

        return view('candidate-profile.edit', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string'],
            'education' => ['nullable', 'string'],
            'experience_summary' => ['nullable', 'string'],
            'total_experience_years' => ['nullable', 'integer', 'min:0', 'max:50'],
            'preferred_job_type' => ['nullable', 'string', 'max:255'],
            'target_companies' => ['nullable', 'string'],
            'preferred_domains' => ['nullable', 'string'],
            'resume' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'resume_text' => ['nullable', 'string'],
            'auto_parse_resume' => ['nullable', 'boolean'],
        ]);

        $resumeText = $validated['resume_text'] ?? null;
        $skillList = $this->splitCsv($validated['skills'] ?? '');
        $targetCompanies = $this->splitCsv($validated['target_companies'] ?? '');
        $preferredDomains = $this->splitCsv($validated['preferred_domains'] ?? '');

        if ($request->boolean('auto_parse_resume') && filled($resumeText)) {
            $parsed = $this->parseResumeText($resumeText);
            $skillList = array_values(array_unique(array_merge($skillList, $parsed['skills'])));
            $validated['education'] = $validated['education'] ?: $parsed['education'];
            $validated['experience_summary'] = $validated['experience_summary'] ?: $parsed['experience_summary'];
            $validated['total_experience_years'] = $validated['total_experience_years'] ?? $parsed['total_experience_years'];
            $validated['preferred_job_type'] = $validated['preferred_job_type'] ?: $parsed['preferred_job_type'];
            $validated['ai_summary'] = $parsed['ai_summary'];
            $validated['is_resume_parsed'] = true;
        }

        if ($request->hasFile('resume')) {
            $validated['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $request->user()->candidateProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'phone' => $validated['phone'] ?? null,
                'location' => $validated['location'] ?? null,
                'skills' => $skillList,
                'education' => $validated['education'] ?? null,
                'experience_summary' => $validated['experience_summary'] ?? null,
                'total_experience_years' => $validated['total_experience_years'] ?? 0,
                'preferred_job_type' => $validated['preferred_job_type'] ?? null,
                'target_companies' => $targetCompanies,
                'preferred_domains' => $preferredDomains,
                'resume_path' => $validated['resume_path'] ?? $request->user()->candidateProfile?->resume_path,
                'resume_text' => $resumeText,
                'ai_summary' => $validated['ai_summary'] ?? $request->user()->candidateProfile?->ai_summary,
                'is_resume_parsed' => $validated['is_resume_parsed'] ?? false,
            ],
        );

        return redirect()->route('candidate-profile.edit')->with('status', 'candidate-profile-updated');
    }

    public function resumePreview(Request $request): StreamedResponse
    {
        $profile = $request->user()->candidateProfile;

        abort_unless($profile?->resume_path, 404);
        abort_unless(Storage::disk('public')->exists($profile->resume_path), 404);

        return Storage::disk('public')->response(
            $profile->resume_path,
            basename($profile->resume_path),
            [
                'Content-Type' => Storage::disk('public')->mimeType($profile->resume_path) ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.basename($profile->resume_path).'"',
            ],
        );
    }

    private function splitCsv(?string $value): array
    {
        return collect(preg_split('/[\r\n,]+/', (string) $value))
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function parseResumeText(string $resumeText): array
    {
        $text = Str::of($resumeText)->lower()->replaceMatches('/\s+/', ' ')->value();
        $skillsCatalog = [
            'php', 'laravel', 'mysql', 'javascript', 'typescript', 'react', 'vue',
            'html', 'css', 'tailwind', 'python', 'java', 'c++', 'sql', 'git',
            'rest api', 'node.js', 'aws', 'excel', 'aptitude', 'data structures',
        ];

        $skills = collect($skillsCatalog)
            ->filter(fn ($skill) => str_contains($text, $skill))
            ->values()
            ->all();

        preg_match('/(\d+)\+?\s+year/', $text, $experienceMatch);
        $education = collect([
            'b.tech', 'b.e', 'bca', 'mca', 'b.sc', 'm.sc', 'mba', 'b.com', 'm.tech',
        ])->first(fn ($keyword) => str_contains($text, $keyword));

        $preferredJobType = collect([
            'full time' => 'Full Time',
            'internship' => 'Internship',
            'remote' => 'Remote',
            'hybrid' => 'Hybrid',
        ])->first(fn ($_value, $keyword) => str_contains($text, $keyword));

        return [
            'skills' => $skills,
            'education' => $education ? Str::upper($education) : null,
            'experience_summary' => Str::of($resumeText)->squish()->limit(280)->value(),
            'total_experience_years' => (int) Arr::get($experienceMatch, 1, 0),
            'preferred_job_type' => $preferredJobType,
            'ai_summary' => 'Basic parser detected '.count($skills).' skills from your resume text and prefilled available details.',
        ];
    }
}
