@extends('layouts.recruiter')
@section('title', 'Dashboard Recruiter')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas rekrutmen')

@section('content')
    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-200/50">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Active</span>
            </div>
            <p class="text-3xl font-extrabold text-gray-900">{{ $totalJobs }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Total Lowongan</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-200/50">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900">{{ $totalApplications }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Total Lamaran</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-amber-200/50">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900">{{ $pendingApplications }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Menunggu Review</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-6 card-hover">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-200/50">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-extrabold text-gray-900">{{ $totalInterviews }}</p>
            <p class="text-xs text-gray-400 font-medium mt-1">Jadwal Interview</p>
        </div>
    </div>

    {{-- Recent Applications --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">Lamaran Terbaru</h2>
                <p class="text-xs text-gray-400 mt-0.5">10 lamaran terakhir yang masuk</p>
            </div>
            <a href="{{ route('recruiter.jobs') }}" class="text-primary text-sm font-semibold hover:text-primary-light transition-colors flex items-center gap-1">
                Lihat Semua
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        @if($recentApplications->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-50/80">
                            <th class="text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Kandidat</th>
                            <th class="text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Posisi</th>
                            <th class="text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Status</th>
                            <th class="text-left text-[11px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recentApplications as $app)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 bg-gradient-to-br from-primary to-primary-light rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0">{{ strtoupper(substr($app->user->name, 0, 1)) }}</div>
                                        <span class="text-sm font-medium text-gray-800 truncate max-w-[140px]">{{ $app->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 truncate max-w-[160px]">{{ $app->job->title }}</td>
                                <td class="px-6 py-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $app->status_badge_class }}">{{ ucfirst($app->status) }}</span></td>
                                <td class="px-6 py-4 text-xs text-gray-400">{{ $app->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <p class="text-gray-400 text-sm">Belum ada lamaran masuk.</p>
            </div>
        @endif
    </div>
@endsection
