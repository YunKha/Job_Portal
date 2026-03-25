@extends('layouts.recruiter')
@section('title', 'Detail Pelamar')
@section('page-title', 'Detail Pelamar')
@section('page-subtitle', $application->user->name)

@section('content')
    <a href="{{ route('recruiter.applicants', $application->job_id) }}" class="text-gray-400 hover:text-primary text-sm font-medium flex items-center gap-1 transition-colors mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Kembali ke Daftar Pelamar
    </a>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Main --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Profile Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
                <div class="bg-gradient-to-br from-primary-800 to-primary p-6 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10"><div class="absolute -top-10 -right-10 w-32 h-32 bg-white rounded-full blur-3xl"></div></div>
                    <div class="relative z-10 flex items-center gap-4">
                        <div class="w-14 h-14 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center text-xl font-bold text-white ring-2 ring-white/20 shrink-0">{{ strtoupper(substr($application->user->name, 0, 1)) }}</div>
                        <div class="text-white min-w-0">
                            <h2 class="text-lg font-extrabold truncate">{{ $application->user->name }}</h2>
                            <p class="text-white/60 text-sm">{{ $application->user->email }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    @if($application->user->candidate)
                        @php $cand = $application->user->candidate; @endphp
                        @if($cand->phone)<div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100/80"><p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1">📱 Telepon</p><p class="text-gray-700 text-sm font-medium">{{ $cand->phone }}</p></div>@endif
                        @if($cand->education)<div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100/80"><p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1">🎓 Pendidikan</p><p class="text-gray-700 text-sm whitespace-pre-line">{{ $cand->education }}</p></div>@endif
                        @if($cand->experience)<div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100/80"><p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1">💼 Pengalaman</p><p class="text-gray-700 text-sm whitespace-pre-line">{{ $cand->experience }}</p></div>@endif
                        @if($cand->skills)<div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100/80"><p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1">⚡ Skills</p><p class="text-gray-700 text-sm">{{ $cand->skills }}</p></div>@endif
                    @endif
                    @if($application->cover_letter)
                        <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-100/80">
                            <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1">📝 Cover Letter</p>
                            <p class="text-gray-700 text-sm whitespace-pre-line leading-relaxed">{{ $application->cover_letter }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Status Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Update Status</h3>
                <form method="POST" action="{{ route('recruiter.applicant.status', $application->id) }}">
                    @csrf @method('PUT')
                    <select name="status" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 outline-none appearance-none cursor-pointer mb-3">
                        @foreach(['pending' => '⏳ Pending', 'reviewed' => '👀 Reviewed', 'interview' => '📅 Interview', 'accepted' => '✅ Accepted', 'rejected' => '❌ Rejected'] as $v => $l)
                            <option value="{{ $v }}" {{ $application->status === $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                    <button class="w-full btn-primary text-white py-3 rounded-xl font-semibold text-sm">Update Status</button>
                </form>
            </div>

            {{-- CV Download --}}
            @if($application->resume_file || optional($application->user->candidate)->resume_file)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6">
                    <h3 class="text-sm font-bold text-gray-900 mb-4">CV / Resume</h3>
                    <a href="{{ route('recruiter.applicant.cv', $application->id) }}" class="w-full btn-primary text-white py-3 rounded-xl font-semibold text-sm inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Download CV
                    </a>
                </div>
            @endif

            {{-- Interview Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6">
                <h3 class="text-sm font-bold text-gray-900 mb-4">Interview</h3>
                @if($application->interview)
                    <div class="bg-purple-50 rounded-xl p-4 space-y-2 text-sm">
                        <p class="text-purple-800 font-semibold flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>{{ $application->interview->scheduled_at->format('d M Y, H:i') }}</p>
                        @if($application->interview->location)<p class="text-purple-600 text-xs">📍 {{ $application->interview->location }}</p>@endif
                    </div>
                @else
                    <a href="{{ route('interviews.create', $application->id) }}" class="w-full bg-purple-50 hover:bg-purple-100 text-purple-700 py-3 rounded-xl font-semibold text-sm text-center block transition-all">📅 Jadwalkan Interview</a>
                @endif
            </div>
        </div>
    </div>
@endsection
