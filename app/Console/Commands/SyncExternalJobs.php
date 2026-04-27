<?php

namespace App\Console\Commands;

use App\Models\CandidateProfile;
use App\Models\User;
use App\Services\ExternalJobSyncService;
use Illuminate\Console\Command;
use RuntimeException;

class SyncExternalJobs extends Command
{
    protected $signature = 'jobs:sync
        {--user_id= : Sync jobs for a specific user}
        {--pages=1 : Number of pages to fetch per profile}
        {--all-profiles : Sync jobs for all saved candidate profiles}';

    protected $description = 'Fetch external jobs from configured providers and store them locally.';

    public function handle(ExternalJobSyncService $externalJobSyncService): int
    {
        $pages = max(1, (int) $this->option('pages'));

        try {
            if ($this->option('user_id')) {
                $user = User::with('candidateProfile')->findOrFail((int) $this->option('user_id'));
                $count = $externalJobSyncService->syncForProfile($user->candidateProfile, $pages)->count();
                $this->info("Imported or refreshed {$count} jobs for user {$user->id}.");

                return self::SUCCESS;
            }

            if ($this->option('all-profiles')) {
                $profiles = CandidateProfile::query()->get();
                $count = $externalJobSyncService->syncForProfiles($profiles, $pages);
                $this->info("Imported or refreshed {$count} jobs across {$profiles->count()} profiles.");

                return self::SUCCESS;
            }

            $profile = CandidateProfile::query()->latest()->first();
            $count = $externalJobSyncService->syncForProfile($profile, $pages)->count();
            $this->info("Imported or refreshed {$count} jobs for the latest candidate profile.");

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
