<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\PreparationTrack;
use App\Services\MatchScoringService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, MatchScoringService $matchScoringService): View
    {
        $user = $request->user()->load([
            'candidateProfile',
            'applications.jobListing',
            'testAttempts.test',
        ]);

        $profile = $user->candidateProfile;
        $matchedJobs = $matchScoringService
            ->rank($profile?->skills ?? [], JobListing::active()->latest()->get())
            ->take(5);

        $totalApplications = $user->applications()->count();
        $applications = $user->applications()->with('jobListing')->latest()->take(5)->get();
        $recentAttempts = $user->testAttempts()->with('test')->latest('completed_at')->take(5)->get();
        $preparationTracks = PreparationTrack::withCount('tests')->latest()->take(3)->get();

        $stats = [
            'profile_completion' => $profile?->completionScore() ?? 0,
            'recommended_jobs' => JobListing::active()->count(),
            'applications' => $totalApplications,
            'avg_test_score' => (int) round($recentAttempts->avg('score') ?? 0),
        ];

        return view('dashboard', compact(
            'profile',
            'matchedJobs',
            'applications',
            'recentAttempts',
            'preparationTracks',
            'stats',
        ));
    }
}
