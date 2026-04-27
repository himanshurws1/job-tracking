<?php

namespace Tests\Unit;

use App\Models\CandidateProfile;
use App\Services\JobSearchProfileBuilder;
use PHPUnit\Framework\TestCase;

class JobSearchProfileBuilderTest extends TestCase
{
    public function test_it_builds_search_criteria_from_candidate_profile(): void
    {
        $profile = new CandidateProfile([
            'skills' => ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
            'preferred_job_type' => 'Full Time',
            'location' => 'Kolkata',
            'target_companies' => ['TCS'],
            'preferred_domains' => ['Software'],
        ]);

        $criteria = (new JobSearchProfileBuilder())->buildFromProfile($profile);

        $this->assertSame('PHP Laravel MySQL JavaScript Full Time TCS', $criteria['keywords']);
        $this->assertSame('Kolkata', $criteria['location']);
        $this->assertSame('in', $criteria['country']);
    }

    public function test_it_normalizes_gurugram_to_gurgaon_for_search(): void
    {
        $profile = new CandidateProfile([
            'skills' => ['Laravel', 'PHP'],
            'location' => 'gurugram',
        ]);

        $criteria = (new JobSearchProfileBuilder())->buildFromProfile($profile);

        $this->assertSame('gurgaon', $criteria['location']);
        $this->assertSame('in', $criteria['country']);
    }
}
