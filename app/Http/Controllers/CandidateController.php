<?php

namespace App\Http\Controllers;

use App\Http\Requests\CandidateProfileRequest;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function profile()
    {
        $candidate = auth()->user()->candidate;
        return view('candidate.profile', compact('candidate'));
    }

    public function edit()
    {
        $candidate = auth()->user()->candidate;
        return view('candidate.edit', compact('candidate'));
    }

    public function update(CandidateProfileRequest $request)
    {
        $candidate = auth()->user()->candidate;

        $data = $request->only(['phone', 'address', 'education', 'experience', 'skills']);

        if ($request->hasFile('resume_file')) {
            if ($candidate->resume_file) {
                Storage::disk('public')->delete($candidate->resume_file);
            }
            $data['resume_file'] = $request->file('resume_file')->store('cv', 'public');
        }

        $candidate->update($data);

        return redirect()->route('candidate.profile')->with('success', 'Profile berhasil diupdate!');
    }
}
