@extends('layouts.app')
@section('title', 'Lowongan Kerja')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    {{-- Header --}}
    <div class="mb-8 lg:mb-10">
        <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900">Lowongan Pekerjaan</h1>
        <p class="text-gray-500 mt-2">Temukan peluang karir terbaik untuk Anda</p>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('jobs.index') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-5 sm:p-6 mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 lg:gap-4">
            <div class="sm:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari posisi atau perusahaan..." class="input-field w-full rounded-xl pl-11 pr-4 py-3 text-sm bg-gray-50/50 focus:bg-white outline-none">
                </div>
            </div>
            <div>
                <select name="location" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer">
                    <option value="">📍 Semua Lokasi</option>
                    @foreach(['Jakarta', 'Bandung', 'Surabaya', 'Balikpapan', 'Makassar'] as $loc)
                        <option value="{{ $loc }}" {{ request('location') === $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="type" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer">
                    <option value="">💼 Semua Tipe</option>
                    @foreach(['full-time' => 'Full Time', 'part-time' => 'Part Time', 'contract' => 'Contract', 'internship' => 'Internship'] as $val => $label)
                        <option value="{{ $val }}" {{ request('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="experience" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer">
                    <option value="">⚡ Semua Level</option>
                    @foreach(['entry' => 'Entry', 'junior' => 'Junior', 'mid' => 'Mid', 'senior' => 'Senior', 'lead' => 'Lead'] as $val => $label)
                        <option value="{{ $val }}" {{ request('experience') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 mt-4">
            <button type="submit" class="btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filter
            </button>
            <a href="{{ route('jobs.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-6 py-2.5 rounded-xl text-sm font-medium transition-all">Reset</a>
        </div>
    </form>

    {{-- Results Count --}}
    @if(request()->hasAny(['search', 'location', 'type', 'experience']))
        <p class="text-sm text-gray-500 mb-6">Menampilkan <span class="font-semibold text-gray-700">{{ $jobs->total() }}</span> hasil</p>
    @endif

    {{-- Jobs Grid --}}
    @if($jobs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            @foreach($jobs as $index => $job)
                <a href="{{ route('jobs.show', $job->id) }}" class="group bg-white rounded-2xl border border-gray-100/80 shadow-sm card-hover overflow-hidden">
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
                        <div class="flex flex-wrap gap-2 text-xs text-gray-500">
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
                        @if($job->deadline)
                            <span class="text-[11px] text-gray-400">s/d {{ $job->deadline->format('d M Y') }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-8">{{ $jobs->withQueryString()->links() }}</div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 sm:p-20 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Hasil</h3>
            <p class="text-gray-400 text-sm mb-6">Coba ubah filter pencarian Anda</p>
            <a href="{{ route('jobs.index') }}" class="inline-block btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Reset Filter</a>
        </div>
    @endif
</div>
@endsection
