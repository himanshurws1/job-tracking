<?php

namespace App\Services;

use App\Models\CandidateProfile;
use App\Models\JobListing;
use App\Services\JobSources\AdzunaJobSource;
use App\Services\JobSources\JSearchJobSource;
use Illuminate\Support\Collection;
use RuntimeException;

class ExternalJobSyncService
{
    public function __construct(
        private readonly AdzunaJobSource $adzunaJobSource,
        private readonly JSearchJobSource $jSearchJobSource,
        private readonly JobSearchProfileBuilder $jobSearchProfileBuilder,
    ) {
    }

    public function syncForProfile(?CandidateProfile $profile, int $pages = 1): Collection
    {
        $criteria = $this->jobSearchProfileBuilder->buildFromProfile($profile);
        $imported = collect();

        for ($page = 1; $page <= $pages; $page++) {
            $jobs = collect();

            foreach ($this->sources() as $source) {
                try {
                    $jobs = $jobs->merge($source($criteria, $page));
                } catch (RuntimeException $exception) {
                    report($exception);
                }
            }

            foreach ($jobs as $jobData) {
                $imported->push($this->persist($jobData));
            }
        }

        return $imported;
    }

    public function syncForProfiles(iterable $profiles, int $pages = 1): int
    {
        $count = 0;

        foreach ($profiles as $profile) {
            $count += $this->syncForProfile($profile, $pages)->count();
        }

        return $count;
    }

    private function persist(array $jobData): JobListing
    {
        $lookup = [
            'source' => $jobData['source'],
            'source_job_id' => $jobData['source_job_id'],
        ];

        unset($jobData['source'], $jobData['source_job_id']);

        return JobListing::updateOrCreate($lookup, $jobData);
    }

    private function sources(): array
    {
        return [
            fn (array $criteria, int $page): array => $this->adzunaJobSource->search($criteria, $page),
            fn (array $criteria, int $page): array => $this->jSearchJobSource->search($criteria, $page),
        ];
    }
}
