<?php

namespace App\Services;

use App\Models\JobListing;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MatchScoringService
{
    public function score(array $candidateSkills, array $jobSkills): int
    {
        $candidate = $this->normalize($candidateSkills);
        $job = $this->normalize($jobSkills);

        if ($job === []) {
            return 0;
        }

        $matches = collect($job)
            ->filter(function (string $jobSkill) use ($candidate): bool {
                return collect($candidate)->contains(function (string $candidateSkill) use ($jobSkill): bool {
                    return $candidateSkill === $jobSkill
                        || str_contains($candidateSkill, $jobSkill)
                        || str_contains($jobSkill, $candidateSkill);
                });
            })
            ->count();

        return (int) round(($matches / count($job)) * 100);
    }

    public function rank(array $candidateSkills, iterable $jobs): Collection
    {
        return collect($jobs)
            ->map(function (JobListing $job) use ($candidateSkills): array {
                return [
                    'job' => $job,
                    'score' => $this->score($candidateSkills, $job->skills_required ?? []),
                ];
            })
            ->sortByDesc('score')
            ->values();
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
}
