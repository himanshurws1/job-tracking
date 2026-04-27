<?php

use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CandidateProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PreparationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/candidate-profile', [CandidateProfileController::class, 'edit'])->name('candidate-profile.edit');
    Route::put('/candidate-profile', [CandidateProfileController::class, 'update'])->name('candidate-profile.update');
    Route::get('/candidate-profile/resume', [CandidateProfileController::class, 'resumePreview'])->name('candidate-profile.resume');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}/resume', [ApplicationController::class, 'resume'])->name('applications.resume');
    Route::get('/jobs', [JobListingController::class, 'index'])->name('jobs.index');
    Route::post('/jobs/refresh', [JobListingController::class, 'refresh'])->name('jobs.refresh');
    Route::get('/jobs/{jobListing}', [JobListingController::class, 'show'])->name('jobs.show');
    Route::get('/jobs/{jobListing}/apply', [ApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{jobListing}/apply', [ApplicationController::class, 'store'])->name('jobs.apply.submit');

    Route::get('/preparation', [PreparationController::class, 'index'])->name('preparation.index');
    Route::get('/preparation/tests/{test}', [PreparationController::class, 'showTest'])->name('preparation.tests.show');
    Route::post('/preparation/tests/{test}', [PreparationController::class, 'submitTest'])->name('preparation.tests.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
