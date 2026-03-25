@extends('layouts.recruiter')
@section('title', 'Jadwalkan Interview')
@section('page-title', 'Jadwalkan Interview')
@section('page-subtitle', 'Untuk ' . $application->user->name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('recruiter.applicant.detail', $application->id) }}" class="text-gray-400 hover:text-primary text-sm font-medium flex items-center gap-1 transition-colors mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Detail Pelamar
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="h-1 bg-gradient-to-r from-purple-400 to-violet-500"></div>
        <div class="p-6 sm:p-8">
            <div class="flex items-center gap-4 mb-8 p-4 bg-purple-50 rounded-xl border border-purple-100">
                <div class="w-11 h-11 bg-gradient-to-br from-purple-400 to-violet-500 rounded-xl flex items-center justify-center text-white font-bold text-sm shrink-0">{{ strtoupper(substr($application->user->name, 0, 1)) }}</div>
                <div>
                    <p class="font-bold text-gray-900">{{ $application->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ $application->job->title }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('interviews.store', $application->id) }}" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="scheduled_at" class="block text-sm font-semibold text-gray-700 mb-2">Tanggal & Waktu</label>
                        <input type="datetime-local" id="scheduled_at" name="scheduled_at" value="{{ old('scheduled_at') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" required>
                        @error('scheduled_at') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Kantor Pusat Lt. 5">
                    </div>
                </div>
                <div>
                    <label for="meeting_link" class="block text-sm font-semibold text-gray-700 mb-2">Link Meeting (opsional)</label>
                    <input type="url" id="meeting_link" name="meeting_link" value="{{ old('meeting_link') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="https://meet.google.com/...">
                </div>
                <div>
                    <label for="interviewer" class="block text-sm font-semibold text-gray-700 mb-2">Interviewer</label>
                    <input type="text" id="interviewer" name="interviewer" value="{{ old('interviewer') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Nama interviewer">
                </div>
                <div>
                    <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                    <textarea id="notes" name="notes" rows="3" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" placeholder="Catatan untuk interview...">{{ old('notes') }}</textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-violet-600 hover:from-purple-600 hover:to-violet-700 text-white py-4 rounded-xl font-semibold text-sm shadow-xl hover:shadow-2xl hover:-translate-y-0.5 transition-all">📅 Jadwalkan Interview</button>
            </form>
        </div>
    </div>
</div>
@endsection
