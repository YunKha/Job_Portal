@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Profil Saya</h1>
        <a href="{{ route('candidate.edit') }}" class="btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
            Edit Profil
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100/80 overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-br from-primary-800 via-primary to-primary-light p-8 sm:p-10 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10"><div class="absolute -top-10 -right-10 w-48 h-48 bg-white rounded-full blur-3xl"></div></div>
            <div class="relative z-10 flex items-center gap-5">
                <div class="w-18 h-18 sm:w-20 sm:h-20 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center text-3xl font-bold text-white ring-2 ring-white/20 shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="text-white min-w-0">
                    <h2 class="text-xl sm:text-2xl font-extrabold truncate">{{ auth()->user()->name }}</h2>
                    <p class="text-white/60 text-sm mt-0.5">{{ auth()->user()->email }}</p>
                    <span class="inline-flex items-center gap-1.5 mt-2 glass px-3 py-1 rounded-full text-[11px] font-semibold text-white">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                        Kandidat Aktif
                    </span>
                </div>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">📱 Telepon</p>
                    <p class="text-gray-800 font-medium">{{ $candidate->phone ?? '—' }}</p>
                </div>
                <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5">📍 Alamat</p>
                    <p class="text-gray-800 font-medium">{{ $candidate->address ?? '—' }}</p>
                </div>
            </div>
            <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">🎓 Pendidikan</p>
                <p class="text-gray-700 text-sm whitespace-pre-line leading-relaxed">{{ $candidate->education ?? '—' }}</p>
            </div>
            <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">💼 Pengalaman</p>
                <p class="text-gray-700 text-sm whitespace-pre-line leading-relaxed">{{ $candidate->experience ?? '—' }}</p>
            </div>
            <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">⚡ Skills</p>
                <p class="text-gray-700 text-sm">{{ $candidate->skills ?? '—' }}</p>
            </div>
            <div class="bg-gray-50/50 rounded-2xl p-5 border border-gray-100/80">
                <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">📄 CV/Resume</p>
                @if($candidate->resume_file)
                    <a href="{{ asset('storage/' . $candidate->resume_file) }}" target="_blank" class="inline-flex items-center gap-2 text-primary hover:text-primary-light font-semibold text-sm transition group">
                        <div class="w-8 h-8 bg-primary-50 rounded-lg flex items-center justify-center group-hover:bg-primary-100 transition-colors">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        Download CV
                    </a>
                @else
                    <p class="text-gray-400 text-sm italic">Belum upload CV</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
