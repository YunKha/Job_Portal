@extends('layouts.app')
@section('title', 'Home')
@section('description', 'Portal rekrutmen kerja PT Pertamina — Temukan karir impianmu')

@section('content')
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-primary-900 via-primary-800 to-primary overflow-hidden min-h-[600px] lg:min-h-[700px] flex items-center">
        {{-- Animated Background Elements --}}
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-72 h-72 bg-accent/10 rounded-full blur-3xl animate-float"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 bg-secondary/5 rounded-full blur-3xl animate-float-delayed"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-primary-light/5 rounded-full blur-3xl"></div>
            {{-- Grid pattern --}}
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2240%22%20height%3D%2240%22%20viewBox%3D%220%200%2040%2040%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M0%200h1v1H0V0zm20%200h1v1h-1V0zM0%2020h1v1H0v-1zm20%200h1v1h-1v-1z%22%2F%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-50"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10 w-full">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                {{-- Text Content --}}
                <div class="animate-slide-up">
                    <div class="inline-flex items-center gap-2 glass rounded-full px-5 py-2.5 mb-8">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
                        </span>
                        <span class="text-white/70 text-sm font-medium">We're hiring — lowongan baru setiap minggu</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white leading-[1.1] mb-6">
                        Bangun Karir
                        <span class="block text-gradient-hero">Bersama Pertamina</span>
                    </h1>

                    <p class="text-lg sm:text-xl text-white/50 mb-10 max-w-xl leading-relaxed">
                        Bergabunglah dengan perusahaan energi nasional terdepan. Temukan peluang karir yang sesuai dengan passion dan keahlianmu.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('jobs.index') }}" class="btn-secondary text-white px-8 py-4 rounded-2xl text-base font-semibold inline-flex items-center justify-center gap-2.5 shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Lihat Lowongan
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="glass hover:bg-white/15 text-white px-8 py-4 rounded-2xl text-base font-semibold inline-flex items-center justify-center gap-2.5 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                Daftar Sekarang
                            </a>
                        @endguest
                    </div>
                </div>

                {{-- Stats Cards --}}
                <div class="hidden lg:block">
                    @php
                        $openJobs = \App\Models\JobListing::where('status', 'open')->count();
                        $totalCandidates = \App\Models\User::where('role', 'candidate')->count();
                        $totalApplications = \App\Models\Application::count();
                    @endphp
                    <div class="grid grid-cols-2 gap-5">
                        <div class="glass rounded-3xl p-7 col-span-2 animate-fade-in" style="animation-delay: 0.2s">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 bg-gradient-to-br from-accent to-accent-light rounded-2xl flex items-center justify-center shadow-lg shadow-accent/20">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-4xl font-extrabold text-white">{{ $openJobs }}</p>
                                    <p class="text-sm text-white/40 font-medium">Lowongan Aktif</p>
                                </div>
                            </div>
                        </div>
                        <div class="glass rounded-3xl p-7 animate-fade-in" style="animation-delay: 0.4s">
                            <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-green-400/20">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <p class="text-3xl font-extrabold text-white">{{ $totalCandidates }}</p>
                            <p class="text-xs text-white/40 font-medium mt-1">Kandidat</p>
                        </div>
                        <div class="glass rounded-3xl p-7 animate-fade-in" style="animation-delay: 0.6s">
                            <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-violet-500 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-purple-400/20">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <p class="text-3xl font-extrabold text-white">{{ $totalApplications }}</p>
                            <p class="text-xs text-white/40 font-medium mt-1">Total Lamaran</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom gradient --}}
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-surface to-transparent"></div>
    </section>

    {{-- Mobile Stats --}}
    <section class="lg:hidden max-w-7xl mx-auto px-4 -mt-8 relative z-20 mb-12">
        @php
            if(!isset($openJobs)) {
                $openJobs = \App\Models\JobListing::where('status', 'open')->count();
                $totalCandidates = \App\Models\User::where('role', 'candidate')->count();
                $totalApplications = \App\Models\Application::count();
            }
        @endphp
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 p-4 text-center border border-gray-100/80">
                <p class="text-2xl font-extrabold text-primary">{{ $openJobs }}</p>
                <p class="text-[11px] text-gray-500 font-medium mt-0.5">Lowongan</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 p-4 text-center border border-gray-100/80">
                <p class="text-2xl font-extrabold text-emerald-600">{{ $totalCandidates }}</p>
                <p class="text-[11px] text-gray-500 font-medium mt-0.5">Kandidat</p>
            </div>
            <div class="bg-white rounded-2xl shadow-lg shadow-gray-200/50 p-4 text-center border border-gray-100/80">
                <p class="text-2xl font-extrabold text-purple-600">{{ $totalApplications }}</p>
                <p class="text-[11px] text-gray-500 font-medium mt-0.5">Lamaran</p>
            </div>
        </div>
    </section>

    {{-- Latest Jobs --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-10">
            <div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900">Lowongan Terbaru</h2>
                <p class="text-gray-500 mt-2">Peluang karir terkini di Pertamina</p>
            </div>
            <a href="{{ route('jobs.index') }}" class="text-primary hover:text-primary-light font-semibold text-sm flex items-center gap-1.5 transition group shrink-0">
                Lihat Semua Lowongan
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        @php $latestJobs = \App\Models\JobListing::with('company')->open()->latest()->take(6)->get(); @endphp

        @if($latestJobs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($latestJobs as $index => $job)
                    <a href="{{ route('jobs.show', $job->id) }}" class="group bg-white rounded-2xl border border-gray-100/80 shadow-sm card-hover overflow-hidden animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                        {{-- Color accent bar --}}
                        <div class="h-1 bg-gradient-to-r from-primary to-accent"></div>
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-light rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-primary/15 group-hover:scale-110 transition-transform duration-300">
                                    {{ strtoupper(substr($job->company->name ?? 'P', 0, 2)) }}
                                </div>
                                <span class="text-[11px] font-semibold px-3 py-1.5 rounded-full {{ $job->type === 'full-time' ? 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100' : ($job->type === 'internship' ? 'bg-purple-50 text-purple-600 ring-1 ring-purple-100' : 'bg-blue-50 text-blue-600 ring-1 ring-blue-100') }}">
                                    {{ ucfirst(str_replace('-', ' ', $job->type)) }}
                                </span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-1.5 group-hover:text-primary transition-colors duration-200 line-clamp-1">{{ $job->title }}</h3>
                            <p class="text-sm text-gray-400 mb-4">{{ $job->company->name ?? 'Pertamina' }}</p>
                            <div class="flex flex-wrap gap-2.5 text-xs text-gray-500">
                                @if($job->location)
                                    <span class="flex items-center gap-1 bg-gray-50 px-2.5 py-1 rounded-lg">
                                        <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ $job->location }}
                                    </span>
                                @endif
                                <span class="flex items-center gap-1 bg-gray-50 px-2.5 py-1 rounded-lg">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    {{ ucfirst($job->experience_level) }}
                                </span>
                            </div>
                        </div>
                        <div class="px-6 py-3.5 bg-gray-50/60 border-t border-gray-100/80 flex items-center justify-between">
                            @if($job->salary_min && $job->salary_max)
                                <span class="text-sm font-bold text-primary">Rp {{ number_format($job->salary_min, 0, ',', '.') }} - {{ number_format($job->salary_max, 0, ',', '.') }}</span>
                            @else
                                <span class="text-sm text-gray-400 font-medium">Negotiable</span>
                            @endif
                            <span class="text-primary font-semibold text-xs flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                Detail
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 sm:p-20 text-center">
                <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Lowongan</h3>
                <p class="text-gray-400 text-sm">Lowongan pekerjaan akan muncul di sini segera.</p>
            </div>
        @endif
    </section>

    {{-- CTA Section --}}
    @guest
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="bg-gradient-to-br from-primary via-primary-light to-accent rounded-3xl p-10 sm:p-14 lg:p-20 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 right-0 w-80 h-80 bg-white rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-white rounded-full blur-3xl translate-y-1/2 -translate-x-1/3"></div>
                </div>
                <div class="relative z-10 text-center max-w-2xl mx-auto">
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-5">Siap Memulai Karir?</h2>
                    <p class="text-lg text-white/60 mb-10">Buat akun gratis dan mulai melamar di perusahaan energi terbesar di Indonesia.</p>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-white text-primary px-8 py-4 rounded-2xl font-bold text-base shadow-2xl hover:shadow-3xl hover:-translate-y-1 transition-all duration-300">
                        Daftar Sekarang — Gratis
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>
        </section>
    @endguest
@endsection
