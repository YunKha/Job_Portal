<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\JobListing;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function apply($jobId)
    {
        $job = JobListing::with('company')->findOrFail($jobId);
        $candidate = auth()->user()->candidate;

        $alreadyApplied = Application::where('job_id', $jobId)
            ->where('candidate_id', $candidate->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Anda sudah melamar pekerjaan ini.');
        }

        return view('applications.apply', compact('job', 'candidate'));
    }

    public function store(ApplicationRequest $request, $jobId)
    {
        $candidate = auth()->user()->candidate;

        $exists = Application::where('job_id', $jobId)
            ->where('candidate_id', $candidate->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah melamar pekerjaan ini.');
        }

        $resumeUrl = null;

        if ($request->boolean('use_profile_cv') && $candidate->resume_file) {
            $resumeUrl = $candidate->resume_file;
        } elseif ($request->hasFile('resume')) {
            $resumeUrl = $request->file('resume')->store('applications', 'public');
        }

        $application = Application::create([
            'job_id' => $jobId,
            'candidate_id' => $candidate->id,
            'resume_url' => $resumeUrl,
            'cover_letter' => $request->cover_letter,
            'status' => 'applied',
        ]);

        $job = JobListing::with('recruiter.user')->find($jobId);
        NotificationService::notify(
            $job->recruiter->user->id,
            'Lamaran Baru',
            auth()->user()->name . ' melamar posisi ' . $job->title,
            'application',
            $application->id,
            'application'
        );

        NotificationService::notify(
            auth()->user()->id,
            'Lamaran Terkirim',
            'Lamaran Anda untuk posisi ' . $job->title . ' telah terkirim.',
            'application',
            $application->id,
            'application'
        );

        return redirect()->route('candidate.applications')->with('success', 'Lamaran berhasil dikirim!');
    }

    public function myApplications()
    {
        $applications = Application::with(['job.company', 'interview'])
            ->where('candidate_id', auth()->user()->candidate->id)
            ->latest()
            ->paginate(10);

        return view('candidate.applications', compact('applications'));
    }
}
