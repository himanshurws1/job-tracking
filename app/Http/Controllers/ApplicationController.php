<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use App\Services\ApplicationResumePdfService;
use App\Services\MatchScoringService;
use App\Services\ResumePolishingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Http;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with('jobListing')
            ->latest()
            ->get();

        $stats = [
            'total' => $applications->count(),
            'ready_for_review' => $applications->where('status', 'ready_for_review')->count(),
            'submitted' => $applications->where('status', 'submitted')->count(),
        ];

        return view('applications.index', compact('applications', 'stats'));
    }

    public function create(
        Request $request,
        JobListing $jobListing,
        MatchScoringService $matchScoringService,
        ResumePolishingService $resumePolishingService,
    ): View|RedirectResponse {
        $profile = $request->user()->candidateProfile;

        if (! $profile) {
            return redirect()
                ->route('candidate-profile.edit')
                ->with('status', 'Please complete your profile before starting an application.');
        }

        if (! filled($profile->resume_path) && ! filled($profile->resume_text) && ! filled($profile->experience_summary)) {
            return redirect()
                ->route('candidate-profile.edit')
                ->with('status', 'Upload your resume PDF and add resume text before applying.');
        }

        $matchScore = $matchScoringService->score($profile->skills ?? [], $jobListing->skills_required ?? []);
        $application = Application::firstOrNew([
            'user_id' => $request->user()->id,
            'job_listing_id' => $jobListing->id,
        ]);

        $draftSource = 'existing';
		
		

        if (
            ! filled($application->tailored_resume)
            || ! filled($application->cover_letter)
            || $resumePolishingService->shouldRefreshDraft($application->status, $application->tailored_resume)
        ) {
            $draft = $resumePolishingService->buildDraft(
                $request->user()->name,
                $profile,
                $jobListing,
                $matchScore,
            );

            if (
                $draft['source'] === 'gemini'
                || ! filled($application->tailored_resume)
                || $application->status !== 'submitted'
            ) {
                $application->fill([
                    'status' => $application->status === 'submitted' ? 'submitted' : 'ready_for_review',
                    'match_score' => $matchScore,
                    'tailored_resume' => $draft['tailored_resume'],
                    'cover_letter' => $draft['cover_letter'],
                ])->save();
            }

            $draftSource = $draft['source'];
        } elseif ($application->status === 'draft') {
            $application->update([
                'status' => 'ready_for_review',
                'match_score' => $matchScore,
            ]);
        }
		
		/* $response = Http::retry(3, 1500, null, false)
    ->timeout(60)
    ->post(
        rtrim((string) config('services.gemini.base_url'), '/')
        .'/models/'.config('services.gemini.model')
        .':generateContent?key='.config('services.gemini.api_key'),
        [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $resumePolishingService->buildPrompt(
    $request->user()->name,
    $profile,
    $jobListing,
    $matchScore,
    $resumeSource ?? '',
    []
)],
                    ],
                ],
            ],
        ],
    );
	
	dd($response->json()); */

        return view('applications.create', [
            'application' => $application->fresh('jobListing'),
            'draftSource' => $draftSource,
            'jobListing' => $jobListing,
            'missingSkills' => $resumePolishingService->detectMissingSkills($profile->skills ?? [], $jobListing->skills_required ?? []),
            'profile' => $profile,
            'resumeIsPdf' => filled($profile->resume_path) && Str::endsWith(Str::lower($profile->resume_path), '.pdf'),
        ]);
    }

    public function store(
        Request $request,
        JobListing $jobListing,
        MatchScoringService $matchScoringService,
        ApplicationResumePdfService $applicationResumePdfService,
    ): RedirectResponse
    {
        $profile = $request->user()->candidateProfile;
        $matchScore = $matchScoringService->score($profile?->skills ?? [], $jobListing->skills_required ?? []);
        $validated = $request->validate([
            'tailored_resume' => ['required', 'string'],
            'cover_letter' => ['required', 'string'],
        ]);

        $application = Application::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'job_listing_id' => $jobListing->id,
            ],
            [
                'status' => 'submitted',
                'match_score' => $matchScore,
                'tailored_resume' => $validated['tailored_resume'],
                'cover_letter' => $validated['cover_letter'],
            ],
        );

        $applicationResumePdfService->store($application->fresh(['user', 'jobListing']));

        return redirect()->route('applications.index')->with('status', 'Application submitted successfully.');
    }

    public function resume(Request $request, Application $application): StreamedResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);
        abort_unless($application->hasGeneratedResume(), 404);

        $path = $application->generatedResumePath();

        return Storage::disk('public')->response(
            $path,
            'application-resume-'.$application->id.'.pdf',
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="application-resume-'.$application->id.'.pdf"',
            ],
        );
    }
}
