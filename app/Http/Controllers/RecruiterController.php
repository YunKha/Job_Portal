<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RecruiterController extends Controller
{
    public function dashboard()
    {
        $recruiter = auth()->user()->recruiter;
        $jobs = JobListing::where('recruiter_id', $recruiter->id)->withCount('applications')->get();
        $totalApplications = $jobs->sum('applications_count');
        $totalJobs = $jobs->count();

        $recentApplications = Application::whereHas('job', function ($q) use ($recruiter) {
            $q->where('recruiter_id', $recruiter->id);
        })->with(['job', 'candidate.user'])->latest()->take(5)->get();

        return view('recruiter.dashboard', compact('jobs', 'totalApplications', 'totalJobs', 'recentApplications'));
    }

    public function myJobs()
    {
        $jobs = JobListing::where('recruiter_id', auth()->user()->recruiter->id)
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('recruiter.jobs', compact('jobs'));
    }

    public function applicants($jobId)
    {
        $job = JobListing::where('recruiter_id', auth()->user()->recruiter->id)
            ->findOrFail($jobId);

        $applications = Application::with(['candidate.user'])
            ->where('job_id', $jobId)
            ->latest()
            ->paginate(10);

        return view('recruiter.applicants', compact('job', 'applications'));
    }

    public function applicantDetail($applicationId)
    {
        $application = Application::with(['candidate.user', 'job.company', 'interview'])
            ->whereHas('job', function ($q) {
                $q->where('recruiter_id', auth()->user()->recruiter->id);
            })
            ->findOrFail($applicationId);

        return view('recruiter.applicant-detail', compact('application'));
    }

    public function updateStatus(Request $request, $applicationId)
    {
        $request->validate([
            'status' => 'required|in:applied,screening,interview,accepted,rejected',
        ]);

        $application = Application::with(['candidate.user', 'job'])
            ->whereHas('job', function ($q) {
                $q->where('recruiter_id', auth()->user()->recruiter->id);
            })
            ->findOrFail($applicationId);

        $oldStatus = $application->status;
        $application->update(['status' => $request->status]);

        NotificationService::notify(
            $application->candidate->user->id,
            'Status Lamaran Diperbarui',
            'Status lamaran Anda untuk posisi ' . $application->job->title . ' berubah dari ' . ucfirst($oldStatus) . ' menjadi ' . ucfirst($request->status),
            'status_change',
            $application->id,
            'application'
        );

        return back()->with('success', 'Status berhasil diupdate!');
    }

    public function downloadCv($applicationId)
    {
        $application = Application::whereHas('job', function ($q) {
            $q->where('recruiter_id', auth()->user()->recruiter->id);
        })->findOrFail($applicationId);

        if (!$application->resume_url) {
            return back()->with('error', 'CV tidak tersedia.');
        }

        return Storage::disk('public')->download($application->resume_url);
    }
}
