<?php

namespace App\Services\JobSources;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use RuntimeException;

class AdzunaJobSource
{
    private const SEARCH_FALLBACKS = [
        ['use_primary_keyword' => false, 'include_location' => true],
        ['use_primary_keyword' => true, 'include_location' => true],
        ['use_primary_keyword' => true, 'include_location' => false],
        ['static_what' => 'developer', 'include_location' => true],
    ];

    public function __construct(private readonly HttpFactory $http)
    {
    }

    public function search(array $criteria, int $page = 1): array
    {
        $appId = config('services.adzuna.app_id');
        $appKey = config('services.adzuna.app_key');

        if (! $appId || ! $appKey) {
            throw new RuntimeException('Adzuna credentials are missing. Please set ADZUNA_APP_ID and ADZUNA_APP_KEY.');
        }

        $country = $criteria['country'] ?? config('services.adzuna.country', 'in');
        $results = [];

        foreach ($this->buildSearchAttempts($criteria) as $params) {
            $response = $this->http
                ->acceptJson()
                ->baseUrl(rtrim((string) config('services.adzuna.base_url', 'https://api.adzuna.com/v1/api'), '/'))
                ->get("jobs/{$country}/search/{$page}", $params);
        // dd($response->json());
            try {
                $response->throw();
            } catch (RequestException $exception) {
                throw new RuntimeException('Adzuna job sync failed: '.$exception->getMessage(), previous: $exception);
            }

            $results = $response->json('results', []);
            
            if (! empty($results)) {
                break;
            }
        }
          //dd($response->json());
        return collect($results)
            ->map(function (array $job) use ($country): array {
                $description = trim((string) Arr::get($job, 'description'));

                return [
                    'source' => 'adzuna',
                    'source_job_id' => 'adzuna:'.(string) Arr::get($job, 'id'),
                    'source_country' => $country,
                    'title' => (string) Arr::get($job, 'title'),
                    'company' => (string) Arr::get($job, 'company.display_name', 'Unknown Company'),
                    'location' => (string) Arr::get($job, 'location.display_name'),
                    'employment_type' => (string) Arr::get($job, 'contract_type'),
                    'sector' => (string) Arr::get($job, 'category.label', 'External'),
                    'experience_level' => null,
                    'description' => $description,
                    'skills_required' => $this->extractSkills($description.' '.Arr::get($job, 'title', '')),
                    'application_url' => (string) Arr::get($job, 'redirect_url'),
                    'salary_min' => Arr::get($job, 'salary_min'),
                    'salary_max' => Arr::get($job, 'salary_max'),
                    'posted_at' => $this->parseDate(Arr::get($job, 'created')),
                    'last_synced_at' => now(),
                    'source_payload' => $job,
                    'is_active' => true,
                ];
            })
            ->values()
            ->all();
    }

    private function buildSearchAttempts(array $criteria): array
    {
        $base = [
            'app_id' => config('services.adzuna.app_id'),
            'app_key' => config('services.adzuna.app_key'),
            'results_per_page' => (int) config('services.adzuna.results_per_page', 20),
        ];

        $what = trim((string) ($criteria['keywords'] ?? ''));
        $where = trim((string) ($criteria['location'] ?? ''));
        $primaryKeyword = $this->extractPrimaryKeyword($what);

        return collect(self::SEARCH_FALLBACKS)
            ->map(function (array $fallback) use ($base, $what, $where, $primaryKeyword): array {
                $params = $base;
                $params['what'] = $fallback['static_what']
                    ?? ($fallback['use_primary_keyword'] ? $primaryKeyword : ($what ?: 'jobs'));

                if (($fallback['include_location'] ?? false) && $where !== '') {
                    $params['where'] = $where;
                }

                return $params;
            })
            ->unique(fn (array $params) => ($params['what'] ?? '').'|'.($params['where'] ?? ''))
            ->values()
            ->all();
    }

    private function extractPrimaryKeyword(string $what): string
    {
        $preferredKeywords = ['laravel', 'php', 'mysql', 'sql', 'javascript', 'react', 'vue', 'python', 'java'];

        foreach ($preferredKeywords as $keyword) {
            if (str_contains(strtolower($what), $keyword)) {
                return strtoupper($keyword) === 'PHP' ? 'PHP' : ucfirst($keyword);
            }
        }

        $firstToken = collect(preg_split('/\s+/', $what))
            ->map(fn ($token) => trim((string) $token))
            ->filter()
            ->first();

        return $firstToken ?: 'jobs';
    }

    private function extractSkills(string $text): array
    {
        $skillsCatalog = [
            'php', 'laravel', 'mysql', 'javascript', 'typescript', 'react', 'vue', 'html',
            'css', 'sql', 'python', 'java', 'git', 'rest api', 'node.js', 'excel',
            'aptitude', 'reasoning', 'communication', 'problem solving', 'typing',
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
