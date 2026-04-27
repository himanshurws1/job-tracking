<?php

namespace Tests\Unit;

use App\Services\MatchScoringService;
use PHPUnit\Framework\TestCase;

class MatchScoringServiceTest extends TestCase
{
    public function test_it_scores_skill_overlap_as_a_percentage(): void
    {
        $service = new MatchScoringService();

        $score = $service->score(
            ['PHP', 'Laravel', 'MySQL', 'JavaScript'],
            ['Laravel', 'MySQL', 'REST API', 'Git'],
        );

        $this->assertSame(50, $score);
    }
}
