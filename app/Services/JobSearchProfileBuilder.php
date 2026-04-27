<?php

namespace App\Services;

use App\Models\CandidateProfile;

class JobSearchProfileBuilder
{
    public function buildFromProfile(?CandidateProfile $profile): array
    {
        if (! $profile) {
            return [
                'keywords' => 'software developer',
                'location' => null,
                'country' => 'in',
            ];
        }

        $keywords = collect($profile->skills ?? [])
            ->take(4)
            ->push($profile->preferred_job_type)
            ->filter()
            ->implode(' ');

        $companyWords = collect($profile->target_companies ?? [])
            ->take(2)
            ->implode(' ');

        return [
            'keywords' => trim($keywords.' '.$companyWords) ?: 'software developer',
            'location' => $this->normalizeLocation($profile->location),
            'country' => $this->inferCountryCode($profile),
            'preferred_domains' => $profile->preferred_domains ?? [],
            'target_companies' => $profile->target_companies ?? [],
        ];
    }

    private function normalizeLocation(?string $location): ?string
    {
        $normalized = strtolower(trim((string) $location));

        return match ($normalized) {
            'gurugram' => 'gurgaon',
            default => $location,
        };
    }

    private function inferCountryCode(CandidateProfile $profile): string
    {
        $location = strtolower((string) $profile->location);

        $indianLocations = [
            'india',
			'India',
            'delhi',
            'new delhi',
            'gurugram',
            'gurgaon',
            'noida',
            'faridabad',
            'ghaziabad',
            'kolkata',
            'mumbai',
            'pune',
            'bengaluru',
            'bangalore',
            'hyderabad',
            'chennai',
            'ahmedabad',
            'jaipur',
            'lucknow',
            'chandigarh',
            'kochi',
        ];

        if ($location === '' || collect($indianLocations)->contains(fn (string $city) => str_contains($location, $city))) {
            return 'in';
        }

        return config('services.adzuna.country', 'in');
    }
}
