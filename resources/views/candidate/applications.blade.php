@extends('layouts.app')
@section('title', 'Lamaran Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-8">Lamaran Saya</h1>

    @if($applications->count() > 0)
        <div class="space-y-4">
            @foreach($applications as $app)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-5 sm:p-6 card-hover overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-primary-light rounded-xl flex items-center justify-center text-white font-bold text-sm shadow-lg shadow-primary/15 shrink-0">
                                {{ strtoupper(substr($app->job->company->name ?? 'P', 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-bold text-gray-900 truncate">{{ $app->job->title }}</h3>
                                <p class="text-sm text-gray-400">{{ $app->job->company->name ?? 'Pertamina' }}</p>
                                <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $app->created_at->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 sm:flex-col sm:items-end">
                            <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $app->status_badge_class }}">{{ ucfirst($app->status) }}</span>
                            @if($app->interview)
                                <span class="text-xs text-purple-600 font-medium flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    {{ $app->interview->scheduled_at->format('d M Y H:i') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $applications->links() }}</div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 sm:p-20 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Lamaran</h3>
            <p class="text-gray-400 text-sm mb-6">Mulai melamar pekerjaan yang Anda inginkan.</p>
            <a href="{{ route('jobs.index') }}" class="inline-block btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Lihat Lowongan</a>
        </div>
    @endif
</div>
@endsection
