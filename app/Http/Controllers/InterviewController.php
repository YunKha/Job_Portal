<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Models\Application;
use App\Models\Interview;
use App\Services\NotificationService;

class InterviewController extends Controller
{
    public function create($applicationId)
    {
        $application = Application::with(['candidate.user', 'job'])
            ->whereHas('job', function ($q) {
                $q->where('recruiter_id', auth()->user()->recruiter->id);
            })
            ->findOrFail($applicationId);

        return view('interviews.create', compact('application'));
    }

    public function store(InterviewRequest $request, $applicationId)
    {
        $application = Application::with(['candidate.user', 'job'])
            ->whereHas('job', function ($q) {
                $q->where('recruiter_id', auth()->user()->recruiter->id);
            })
            ->findOrFail($applicationId);

        Interview::create([
            'application_id' => $application->id,
            'scheduled_at' => $request->scheduled_at,
            'location' => $request->location,
            'meeting_link' => $request->meeting_link,
            'interviewer' => $request->interviewer,
            'notes' => $request->notes,
        ]);

        $application->update(['status' => 'interview']);

        NotificationService::notify(
            $application->candidate->user->id,
            'Interview Dijadwalkan',
            'Interview untuk posisi ' . $application->job->title . ' dijadwalkan pada ' . $request->scheduled_at,
            'interview',
            $application->id,
            'application'
        );

        return redirect()->route('recruiter.applicant.detail', $applicationId)
            ->with('success', 'Interview berhasil dijadwalkan!');
    }

    public function candidateInterviews()
    {
        $interviews = Interview::with(['application.job.company'])
            ->whereHas('application', function ($q) {
                $q->where('candidate_id', auth()->user()->candidate->id);
            })
            ->orderBy('scheduled_at', 'asc')
            ->paginate(10);

        return view('candidate.interviews', compact('interviews'));
    }
}
