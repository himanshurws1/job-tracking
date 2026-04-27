<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Services\ExternalJobSyncService;
use App\Services\MatchScoringService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class JobListingController extends Controller
{
    public function index(Request $request, MatchScoringService $matchScoringService): View
    {
        $profile = $request->user()->candidateProfile;
        $jobs = JobListing::active()->latest()->get();
        $matchedJobs = $matchScoringService->rank($profile?->skills ?? [], $jobs);

        return view('jobs.index', [
            'profile' => $profile,
            'matchedJobs' => $matchedJobs,
        ]);
    }

    public function show(Request $request, JobListing $jobListing, MatchScoringService $matchScoringService): View
    {
        $profile = $request->user()->candidateProfile;
        $matchScore = $matchScoringService->score($profile?->skills ?? [], $jobListing->skills_required ?? []);
        $application = $request->user()->applications()->where('job_listing_id', $jobListing->id)->first();

        return view('jobs.show', compact('jobListing', 'profile', 'matchScore', 'application'));
    }

    public function refresh(Request $request, ExternalJobSyncService $externalJobSyncService): RedirectResponse
    {
        try {
            $count = $externalJobSyncService->syncForProfile($request->user()->candidateProfile, 1)->count();

            return redirect()
                ->route('jobs.index')
                ->with('status', "{$count} jobs refreshed from external APIs for your current profile.");
        } catch (RuntimeException $exception) {
            return redirect()
                ->route('jobs.index')
                ->with('status', $exception->getMessage());
        }
    }
}
