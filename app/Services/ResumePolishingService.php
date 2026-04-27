<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\JobListing;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class ResumePolishingService
{
    public function buildDraft(string $candidateName, CandidateProfile $profile, JobListing $jobListing, int $matchScore): array
    {
        $resumeSource = $this->resumeSource($candidateName, $profile);
        $missingSkills = $this->detectMissingSkills($profile->skills ?? [], $jobListing->skills_required ?? []);

        if (! config('services.gemini.api_key')) {
            return [
                'tailored_resume' => $this->fallbackResume($candidateName, $profile, $jobListing, $matchScore, $missingSkills, $resumeSource),
                'cover_letter' => $this->fallbackCoverLetter($candidateName, $profile, $jobListing, $missingSkills),
                'source' => 'fallback',
            ];
        }

        try {
            $response = Http::retry(3, 1500, null, false)
                ->timeout(60)
                ->post(
                    rtrim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta'), '/')
                    .'/models/'.config('services.gemini.model', 'gemini-2.5-flash')
                    .':generateContent?key='.config('services.gemini.api_key'),
                    [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $this->buildPrompt($candidateName, $profile, $jobListing, $matchScore, $resumeSource, $missingSkills)],
                                ],
                            ],
                        ],
                        'generationConfig' => [
                            'responseMimeType' => 'application/json',
                        ],
                    ],
                );

            if (! $response->successful()) {
                throw new \RuntimeException('Gemini request failed with status '.$response->status());
            }

            $payload = $response->json();
            $payload = $this->extractJsonPayload($payload);

            if (filled($payload['polished_resume'] ?? null) && filled($payload['cover_letter'] ?? null)) {
                return [
                    'tailored_resume' => trim((string) $payload['polished_resume']),
                    'cover_letter' => trim((string) $payload['cover_letter']),
                    'source' => 'gemini',
                ];
            }
        } catch (Throwable) {
            // Fall back to the local builder if Gemini is unavailable or the response is malformed.
        }

        return [
            'tailored_resume' => $this->fallbackResume($candidateName, $profile, $jobListing, $matchScore, $missingSkills, $resumeSource),
            'cover_letter' => $this->fallbackCoverLetter($candidateName, $profile, $jobListing, $missingSkills),
            'source' => 'fallback',
        ];
    }

    public function shouldRefreshDraft(?string $status, ?string $currentResume = null): bool
    {
        return filled(config('services.gemini.api_key'))
            && ($status !== 'submitted' || str_contains((string) $currentResume, 'Source Resume Text'));
    }

    public function detectMissingSkills(array $candidateSkills, array $jobSkills): array
    {
        $candidate = $this->normalize($candidateSkills);
        $indexedCandidate = collect($candidate)
            ->mapWithKeys(fn (string $skill): array => [$skill => true]);

        return collect($jobSkills)
            ->map(fn ($skill) => trim((string) $skill))
            ->filter()
            ->reject(function (string $jobSkill) use ($indexedCandidate): bool {
                $normalizedJobSkill = $this->normalize([$jobSkill])[0] ?? null;

                return $normalizedJobSkill && $indexedCandidate->has($normalizedJobSkill);
            })
            ->values()
            ->all();
    }

    public function buildPrompt(
        string $candidateName,
        CandidateProfile $profile,
        JobListing $jobListing,
        int $matchScore,
        string $resumeSource,
        array $missingSkills,
    ): string {
        return <<<PROMPT
You are helping a job candidate tailor a resume and cover letter for one specific job.

Return valid JSON only with exactly these keys:
- polished_resume
- cover_letter

Rules:
- Keep the resume truthful and do not invent experience, education, projects, certifications, or employers.
- Improve phrasing, structure, and relevance to the job description.
- If some required skills are missing, do not fake them. Instead, emphasize transferable experience and willingness to learn.
- Write the polished resume as plain text with short sections and bullet-style lines using hyphens.
- Write the cover letter in a concise professional tone.

Candidate name: {$candidateName}
Current match score: {$matchScore}%
Candidate profile skills: {$this->stringList($profile->skills ?? [])}
Candidate education: {$profile->education}
Candidate experience summary: {$profile->experience_summary}
Candidate preferred job type: {$profile->preferred_job_type}
Missing job skills from profile: {$this->stringList($missingSkills)}

Current resume/source text:
{$resumeSource}

Target job:
Title: {$jobListing->title}
Company: {$jobListing->company}
Location: {$jobListing->location}
Employment type: {$jobListing->employment_type}
Required skills: {$this->stringList($jobListing->skills_required ?? [])}
Job description:
{$jobListing->description}
PROMPT;
    }

    private function extractJsonPayload(array $response): array
    {
        $text = collect($response['candidates'] ?? [])
            ->flatMap(fn (array $candidate): array => $candidate['content']['parts'] ?? [])
            ->filter(fn (array $part): bool => filled($part['text'] ?? null))
            ->pluck('text')
            ->implode("\n");

        if (! is_string($text) || blank($text)) {
            return [];
        }

        if (preg_match('/\{.*\}/s', $text, $matches) !== 1) {
            return [];
        }

        $decoded = json_decode($matches[0], true);

        return is_array($decoded) ? $decoded : [];
    }

    private function fallbackResume(
        string $candidateName,
        CandidateProfile $profile,
        JobListing $jobListing,
        int $matchScore,
        array $missingSkills,
        string $resumeSource,
    ): string {
        $skills = $this->stringList($profile->skills ?? []);
        $missing = $this->stringList($missingSkills) ?: 'No major skill gaps detected';

        return "{$candidateName}\n".
            "Target Role: {$jobListing->title} at {$jobListing->company}\n".
            "Location Preference: ".($profile->location ?: 'Flexible')."\n".
            "Match Score: {$matchScore}%\n\n".
            "Professional Summary\n".
            '- '.($profile->experience_summary ?: 'Add a stronger experience summary in your profile for better AI tailoring.')."\n".
            '- Focused on relevant work aligned to '.$jobListing->title.".\n\n".
            "Core Skills\n".
            '- '.$skills."\n\n".
            "Education\n".
            '- '.($profile->education ?: 'Add your education details in the profile.')."\n\n".
            "Resume Notes\n".
            '- Job-relevant missing areas: '.$missing."\n".
            '- Highlight transferable project work and measurable outcomes during final review.'."\n\n".
            "Source Resume Text\n".
            $resumeSource;
    }

    private function fallbackCoverLetter(
        string $candidateName,
        CandidateProfile $profile,
        JobListing $jobListing,
        array $missingSkills,
    ): string {
        $missing = $this->stringList($missingSkills);

        return "Dear Hiring Team,\n\n".
            "I am excited to apply for the {$jobListing->title} role at {$jobListing->company}. ".
            ($profile->experience_summary ?: 'My background includes hands-on project work and focused preparation relevant to this opportunity.')."\n\n".
            "My profile aligns with your needs in {$this->stringList($jobListing->skills_required ?? [])}. ".
            ($missing ? "I am also actively strengthening areas such as {$missing}." : 'I am confident my current profile aligns well with the role.')."\n\n".
            "Thank you for your time and consideration.\n\n".
            "Sincerely,\n{$candidateName}";
    }

    private function resumeSource(string $candidateName, CandidateProfile $profile): string
    {
        if (filled($profile->resume_text)) {
            return (string) $profile->resume_text;
        }

        return "{$candidateName}\n".
            'Skills: '.$this->stringList($profile->skills ?? [])."\n".
            'Experience Summary: '.($profile->experience_summary ?: 'Not provided')."\n".
            'Education: '.($profile->education ?: 'Not provided')."\n".
            'Preferred Job Type: '.($profile->preferred_job_type ?: 'Not provided');
    }

    private function normalize(array $skills): array
    {
        return collect($skills)
            ->map(fn ($skill) => Str::of((string) $skill)->lower()->replace(['.', '-', '_'], ' ')->squish()->value())
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function stringList(array $items): string
    {
        return collect($items)
            ->map(fn ($item) => trim((string) $item))
            ->filter()
            ->implode(', ');
    }
}
