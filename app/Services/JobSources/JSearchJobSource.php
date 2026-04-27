<?php

namespace App\Services\JobSources;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use RuntimeException;

class JSearchJobSource
{
    private const SEARCH_FALLBACKS = [
        ['use_primary_keyword' => false, 'include_location' => true],
        ['use_primary_keyword' => true, 'include_location' => true],
        ['static_query' => 'software developer', 'include_location' => true],
        ['static_query' => 'php developer', 'include_location' => true],
        ['static_query' => 'software developer', 'include_location' => false],
    ];

    public function __construct(private readonly HttpFactory $http)
    {
    }

    public function search(array $criteria, int $page = 1): array
    {
        $apiKey = config('services.jsearch.api_key');
        $host = config('services.jsearch.host', 'jsearch.p.rapidapi.com');

        if (! $apiKey || ! $host) {
            throw new RuntimeException('JSearch credentials are missing. Please set JSEARCH_API_KEY and JSEARCH_HOST.');
        }

        $results = [];

        foreach ($this->buildSearchAttempts($criteria, $page) as $params) {
            $response = $this->http
                ->acceptJson()
                ->withHeaders([
                    'x-rapidapi-key' => $apiKey,
                    'x-rapidapi-host' => $host,
                ])
                ->baseUrl(rtrim((string) config('services.jsearch.base_url', 'https://jsearch.p.rapidapi.com'), '/'))
                ->get('search', $params);

            try {
                $response->throw();
            } catch (RequestException $exception) {
                throw new RuntimeException('JSearch job sync failed: '.$exception->getMessage(), previous: $exception);
            }

            $results = $response->json('data', []);

            if (! empty($results)) {
                break;
            }
        }

        return collect($results)
            ->map(function (array $job): array {
                $description = trim((string) Arr::get($job, 'job_description'));
                $highlights = Arr::get($job, 'job_highlights', []);
                $requiredSkills = collect(Arr::get($job, 'job_required_skills', []))
                    ->filter()
                    ->values()
                    ->all();

                return [
                    'source' => 'jsearch',
                    'source_job_id' => 'jsearch:'.(string) Arr::get($job, 'job_id'),
                    'source_country' => strtolower((string) Arr::get($job, 'job_country')) ?: null,
                    'title' => (string) Arr::get($job, 'job_title'),
                    'company' => (string) Arr::get($job, 'employer_name', 'Unknown Company'),
                    'location' => $this->formatLocation($job),
                    'employment_type' => (string) Arr::get($job, 'job_employment_type'),
                    'sector' => (string) Arr::get($job, 'employer_company_type', 'External'),
                    'experience_level' => $this->inferExperienceLevel($job),
                    'description' => $description,
                    'skills_required' => $requiredSkills !== []
                        ? $this->normalizeSkills($requiredSkills)
                        : $this->extractSkills($description.' '.json_encode($highlights)),
                    'application_url' => (string) (Arr::get($job, 'job_apply_link') ?: Arr::get($job, 'job_google_link')),
                    'salary_min' => Arr::get($job, 'job_min_salary'),
                    'salary_max' => Arr::get($job, 'job_max_salary'),
                    'posted_at' => $this->parseDate(Arr::get($job, 'job_posted_at_datetime_utc')),
                    'last_synced_at' => now(),
                    'source_payload' => $job,
                    'is_active' => true,
                ];
            })
            ->filter(fn (array $job) => filled($job['title']) && filled($job['source_job_id']))
            ->values()
            ->all();
    }

    private function buildParams(array $criteria, int $page): array
    {
        return [
            'query' => trim((string) ($criteria['keywords'] ?? 'software developer')),
            'page' => max(1, $page),
            'num_pages' => (int) config('services.jsearch.num_pages', 1),
        ];
    }

    private function buildSearchAttempts(array $criteria, int $page): array
    {
        $base = $this->buildParams($criteria, $page);
        $query = trim((string) ($criteria['keywords'] ?? 'software developer'));
        $location = trim((string) ($criteria['location'] ?? ''));
        $primaryKeyword = $this->extractPrimaryKeyword($query);

        return collect(self::SEARCH_FALLBACKS)
            ->map(function (array $fallback) use ($base, $query, $location, $primaryKeyword): array {
                $params = $base;
                $queryValue = $fallback['static_query']
                    ?? ($fallback['use_primary_keyword'] ? $primaryKeyword : ($query ?: 'software developer'));

                if (($fallback['include_location'] ?? false) && $location !== '') {
                    $queryValue .= ' in '.$location;
                }

                $params['query'] = $queryValue;

                return $params;
            })
            ->unique(fn (array $params) => $params['query'])
            ->values()
            ->all();
    }

    private function extractPrimaryKeyword(string $query): string
    {
        $preferredKeywords = ['laravel', 'php', 'mysql', 'sql', 'javascript', 'react', 'vue', 'python', 'java'];

        foreach ($preferredKeywords as $keyword) {
            if (str_contains(strtolower($query), $keyword)) {
                return strtoupper($keyword) === 'PHP' ? 'PHP' : ucfirst($keyword);
            }
        }

        return 'software developer';
    }

    private function formatLocation(array $job): ?string
    {
        $parts = collect([
            Arr::get($job, 'job_city'),
            Arr::get($job, 'job_state'),
            Arr::get($job, 'job_country'),
        ])->filter();

        if ($parts->isNotEmpty()) {
            return $parts->implode(', ');
        }

        if (Arr::get($job, 'job_is_remote')) {
            return 'Remote';
        }

        return null;
    }

    private function inferExperienceLevel(array $job): ?string
    {
        $months = Arr::get($job, 'job_required_experience.required_experience_in_months');

        if (is_numeric($months)) {
            $years = (int) floor(((int) $months) / 12);

            return ($years > 0 ? $years.' years' : 'Less than 1 year');
        }

        if (Arr::get($job, 'job_required_experience.no_experience_required') === 'true') {
            return 'No experience required';
        }

        return null;
    }

    private function normalizeSkills(array $skills): array
    {
        return collect($skills)
            ->map(fn ($skill) => strtoupper(trim((string) $skill)))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function extractSkills(string $text): array
    {
        $skillsCatalog = [
            'php', 'laravel', 'mysql', 'javascript', 'typescript', 'react', 'vue', 'html',
            'css', 'sql', 'python', 'java', 'git', 'rest api', 'node.js', 'excel',
            'aws', 'communication', 'problem solving', 'leadership',
        ];

        $haystack = strtolower($text);

        return collect($skillsCatalog)
            ->filter(fn (string $skill) => str_contains($haystack, strtolower($skill)))
            ->map(fn (string $skill) => strtoupper($skill))
            ->values()
            ->all();
    }

    private function parseDate(?string $date): ?Carbon
    {
        if (! $date) {
            return null;
        }

        return Carbon::parse($date);
    }
}
