<?php

namespace Tests\Feature;

use App\Models\CandidateProfile;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_dashboard_and_job_matches(): void
    {
        $user = User::factory()->create();

        CandidateProfile::create([
            'user_id' => $user->id,
            'skills' => ['PHP', 'Laravel', 'MySQL'],
            'education' => 'B.Tech',
            'experience_summary' => 'Built Laravel CRUD applications.',
            'preferred_job_type' => 'Full Time',
        ]);

        JobListing::create([
            'title' => 'Laravel Developer',
            'company' => 'Demo Corp',
            'skills_required' => ['Laravel', 'MySQL'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Laravel Developer');
        $response->assertSee('Match');
    }
}
