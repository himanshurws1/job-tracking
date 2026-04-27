<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\JobListing;
use App\Models\User;
use App\Services\ExternalJobSyncService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExternalJobSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_imports_external_jobs_for_a_profile(): void
    {
        config()->set('services.adzuna.app_id', 'demo-id');
        config()->set('services.adzuna.app_key', 'demo-key');

        Http::fake([
            'https://api.adzuna.com/*' => Http::response([
                'results' => [
                    [
                        'id' => 'adzuna-123',
                        'title' => 'Laravel Developer',
                        'description' => 'Looking for PHP Laravel MySQL developer',
                        'redirect_url' => 'https://example.com/job/1',
                        'created' => '2026-04-23T10:00:00Z',
                        'company' => ['display_name' => 'TCS'],
                        'location' => ['display_name' => 'Kolkata'],
                        'contract_type' => 'full_time',
                        'category' => ['label' => 'IT Jobs'],
                        'salary_min' => 500000,
                        'salary_max' => 900000,
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $profile = CandidateProfile::create([
            'user_id' => $user->id,
            'skills' => ['PHP', 'Laravel', 'MySQL'],
            'location' => 'Kolkata',
            'preferred_job_type' => 'Full Time',
            'target_companies' => ['TCS'],
        ]);

        $imported = app(ExternalJobSyncService::class)->syncForProfile($profile);

        $this->assertCount(1, $imported);
        $this->assertDatabaseHas('job_listings', [
            'source' => 'adzuna',
            'source_job_id' => 'adzuna:adzuna-123',
            'title' => 'Laravel Developer',
            'company' => 'TCS',
        ]);

        $job = JobListing::first();

        $this->assertSame(['PHP', 'LARAVEL', 'MYSQL'], array_intersect(['PHP', 'LARAVEL', 'MYSQL'], $job->skills_required));
    }
}
