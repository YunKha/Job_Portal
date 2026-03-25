<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Http\Requests\JobRequest;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobListing::with(['company', 'recruiter.user'])
            ->open()
            ->filterLocation($request->location)
            ->filterType($request->type)
            ->filterExperience($request->experience)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12);

        return view('jobs.index', compact('jobs'));
    }

    public function show($id)
    {
        $job = JobListing::with(['company', 'recruiter.user'])->findOrFail($id);
        $hasApplied = false;

        if (auth()->check() && auth()->user()->isCandidate()) {
            $candidate = auth()->user()->candidate;
            if ($candidate) {
                $hasApplied = $job->applications()->where('candidate_id', $candidate->id)->exists();
            }
        }

        return view('jobs.show', compact('job', 'hasApplied'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(JobRequest $request)
    {
        $recruiter = auth()->user()->recruiter;

        JobListing::create([
            'company_id' => $recruiter->company_id,
            'recruiter_id' => $recruiter->id,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'type' => $request->type,
            'experience_level' => $request->experience_level,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'status' => $request->status ?? 'open',
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('recruiter.jobs')->with('success', 'Job berhasil dibuat!');
    }

    public function edit($id)
    {
        $job = JobListing::where('recruiter_id', auth()->user()->recruiter->id)->findOrFail($id);
        return view('jobs.edit', compact('job'));
    }

    public function update(JobRequest $request, $id)
    {
        $job = JobListing::where('recruiter_id', auth()->user()->recruiter->id)->findOrFail($id);

        $job->update($request->validated());

        return redirect()->route('recruiter.jobs')->with('success', 'Job berhasil diupdate!');
    }

    public function destroy($id)
    {
        $job = JobListing::where('recruiter_id', auth()->user()->recruiter->id)->findOrFail($id);
        $job->delete();

        return redirect()->route('recruiter.jobs')->with('success', 'Job berhasil dihapus!');
    }
}
