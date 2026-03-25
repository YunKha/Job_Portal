@extends('layouts.app')
@section('title', $job->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('jobs.index') }}" class="hover:text-primary transition-colors">Lowongan</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-gray-600 truncate max-w-[200px]">{{ $job->title }}</span>
    </nav>

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Main Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Header Card --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100/80 overflow-hidden">
                <div class="bg-gradient-to-br from-primary-800 via-primary to-primary-light p-8 sm:p-10 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -top-10 -right-10 w-48 h-48 bg-white rounded-full blur-3xl"></div>
                    </div>
                    <div class="relative z-10 flex flex-col sm:flex-row items-start gap-5">
                        <div class="w-16 h-16 bg-white/15 backdrop-blur-sm rounded-2xl flex items-center justify-center text-2xl font-bold text-white shrink-0 ring-2 ring-white/20">
                            {{ strtoupper(substr($job->company->name ?? 'P', 0, 2)) }}
                        </div>
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight mb-2">{{ $job->title }}</h1>
                            <p class="text-white/60 text-lg">{{ $job->company->name ?? 'Pertamina' }}</p>
                            <div class="flex flex-wrap gap-2.5 mt-4">
                                <span class="glass text-white px-4 py-1.5 rounded-full text-xs font-semibold">{{ ucfirst(str_replace('-', ' ', $job->type)) }}</span>
                                <span class="glass text-white px-4 py-1.5 rounded-full text-xs font-semibold">{{ ucfirst($job->experience_level) }} Level</span>
                                @if($job->location)
                                    <span class="glass text-white px-4 py-1.5 rounded-full text-xs font-semibold">📍 {{ $job->location }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8 sm:p-10">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <div class="w-1.5 h-6 bg-primary rounded-full"></div>
                        Deskripsi Pekerjaan
                    </h3>
                    <div class="text-gray-600 leading-relaxed whitespace-pre-line text-sm">{{ $job->description }}</div>
                </div>
            </div>

            {{-- Apply Button (Mobile) --}}
            <div class="lg:hidden">
                @auth
                    @if(auth()->user()->isCandidate())
                        @if($hasApplied)
                            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 text-center">
                                <div class="flex items-center justify-center gap-2 text-emerald-700 font-semibold">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Anda sudah melamar posisi ini
                                </div>
                            </div>
                        @else
                            <a href="{{ route('applications.apply', $job->id) }}" class="block w-full btn-secondary text-white text-center py-4 rounded-2xl font-semibold text-base shadow-xl">Lamar Sekarang</a>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full btn-primary text-white text-center py-4 rounded-2xl font-semibold text-base shadow-xl">Login untuk Melamar</a>
                @endauth
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Info Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6 space-y-5">
                <div>
                    <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Gaji</p>
                    @if($job->salary_min && $job->salary_max)
                        <p class="text-base font-bold text-gray-900">Rp {{ number_format($job->salary_min, 0, ',', '.') }} - {{ number_format($job->salary_max, 0, ',', '.') }}</p>
                    @else
                        <p class="text-base font-bold text-gray-900">Negotiable</p>
                    @endif
                </div>
                <div class="border-t border-gray-100 pt-5">
                    <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Deadline</p>
                    <p class="text-sm font-semibold text-gray-700">{{ $job->deadline ? $job->deadline->format('d M Y') : 'Belum ditentukan' }}</p>
                </div>
                <div class="border-t border-gray-100 pt-5">
                    <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Diposting</p>
                    <p class="text-sm font-semibold text-gray-700">{{ $job->created_at->format('d M Y') }}</p>
                </div>
                <div class="border-t border-gray-100 pt-5">
                    <p class="text-[11px] text-gray-400 font-semibold uppercase tracking-wider mb-1.5">Tipe</p>
                    <span class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $job->type === 'full-time' ? 'bg-emerald-50 text-emerald-600' : ($job->type === 'internship' ? 'bg-purple-50 text-purple-600' : 'bg-blue-50 text-blue-600') }}">
                        {{ ucfirst(str_replace('-', ' ', $job->type)) }}
                    </span>
                </div>
            </div>

            {{-- Apply Card (Desktop) --}}
            <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6">
                @auth
                    @if(auth()->user()->isCandidate())
                        @if($hasApplied)
                            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 text-center">
                                <p class="text-emerald-700 font-semibold text-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Sudah melamar
                                </p>
                            </div>
                        @else
                            <a href="{{ route('applications.apply', $job->id) }}" class="block w-full btn-secondary text-white text-center py-4 rounded-xl font-semibold text-sm shadow-xl">🚀 Lamar Sekarang</a>
                            <p class="text-[11px] text-gray-400 text-center mt-3">Pastikan profil Anda sudah lengkap</p>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block w-full btn-primary text-white text-center py-4 rounded-xl font-semibold text-sm shadow-xl">Login untuk Melamar</a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
