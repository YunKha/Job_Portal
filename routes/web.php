<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\NotificationController;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Public Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');

    // Candidate routes
    Route::middleware('role:candidate')->prefix('candidate')->group(function () {
        Route::get('/profile', [CandidateController::class, 'profile'])->name('candidate.profile');
        Route::get('/profile/edit', [CandidateController::class, 'edit'])->name('candidate.edit');
        Route::put('/profile', [CandidateController::class, 'update'])->name('candidate.update');

        Route::get('/jobs/{jobId}/apply', [ApplicationController::class, 'apply'])->name('applications.apply');
        Route::post('/jobs/{jobId}/apply', [ApplicationController::class, 'store'])->name('applications.store');
        Route::get('/applications', [ApplicationController::class, 'myApplications'])->name('candidate.applications');

        Route::get('/interviews', [InterviewController::class, 'candidateInterviews'])->name('candidate.interviews');
    });

    // Recruiter routes
    Route::middleware('role:recruiter')->prefix('recruiter')->group(function () {
        Route::get('/dashboard', [RecruiterController::class, 'dashboard'])->name('recruiter.dashboard');
        Route::get('/jobs', [RecruiterController::class, 'myJobs'])->name('recruiter.jobs');

        Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{id}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');

        Route::get('/jobs/{jobId}/applicants', [RecruiterController::class, 'applicants'])->name('recruiter.applicants');
        Route::get('/applicant/{applicationId}', [RecruiterController::class, 'applicantDetail'])->name('recruiter.applicant.detail');
        Route::put('/applicant/{applicationId}/status', [RecruiterController::class, 'updateStatus'])->name('recruiter.applicant.status');
        Route::get('/applicant/{applicationId}/cv', [RecruiterController::class, 'downloadCv'])->name('recruiter.applicant.cv');

        Route::get('/interview/{applicationId}/create', [InterviewController::class, 'create'])->name('interviews.create');
        Route::post('/interview/{applicationId}', [InterviewController::class, 'store'])->name('interviews.store');
    });
});
