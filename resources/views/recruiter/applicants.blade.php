@extends('layouts.recruiter')
@section('title', 'Pelamar - ' . $job->title)
@section('page-title', 'Pelamar')
@section('page-subtitle', $job->title)

@section('content')
    <div class="mb-6">
        <a href="{{ route('recruiter.jobs') }}" class="text-gray-400 hover:text-primary text-sm font-medium flex items-center gap-1 transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Kelola Jobs
        </a>
    </div>

    @if($applications->count() > 0)
        <div class="space-y-4">
            @foreach($applications as $app)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-5 sm:p-6 card-hover">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-11 h-11 bg-gradient-to-br from-primary to-primary-light rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-primary/15 shrink-0">
                                {{ strtoupper(substr($app->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-gray-900 truncate">{{ $app->user->name }}</h3>
                                <p class="text-xs text-gray-400">{{ $app->user->email }} · {{ $app->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <span class="px-3 py-1.5 rounded-full text-[11px] font-semibold {{ $app->status_badge_class }}">{{ ucfirst($app->status) }}</span>
                            <a href="{{ route('recruiter.applicant.detail', $app->id) }}" class="btn-primary text-white px-4 py-2 rounded-xl text-xs font-semibold">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Pelamar</h3>
            <p class="text-gray-400 text-sm">Belum ada yang melamar posisi ini.</p>
        </div>
    @endif
@endsection
