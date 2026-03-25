@extends('layouts.recruiter')
@section('title', 'Kelola Jobs')
@section('page-title', 'Kelola Jobs')
@section('page-subtitle', 'Daftar lowongan yang Anda kelola')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-gray-500">Total <span class="font-semibold text-gray-700">{{ $jobs->count() }}</span> lowongan</p>
        <a href="{{ route('jobs.create') }}" class="btn-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Buat Lowongan Baru
        </a>
    </div>

    @if($jobs->count() > 0)
        <div class="space-y-4">
            @foreach($jobs as $job)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-5 sm:p-6 card-hover">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-3 mb-1.5">
                                <h3 class="font-bold text-gray-900 text-lg truncate">{{ $job->title }}</h3>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 {{ $job->status === 'open' ? 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100' : ($job->status === 'closed' ? 'bg-red-50 text-red-600 ring-1 ring-red-100' : 'bg-gray-100 text-gray-500') }}">{{ ucfirst($job->status) }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-400">
                                @if($job->location)<span class="flex items-center gap-1"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>{{ $job->location }}</span>@endif
                                <span>{{ ucfirst(str_replace('-', ' ', $job->type)) }}</span>
                                <span>{{ $job->applications_count ?? $job->applications->count() }} pelamar</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('recruiter.applicants', $job->id) }}" class="bg-primary-50 hover:bg-primary-100 text-primary px-4 py-2 rounded-xl text-xs font-semibold transition-all">Pelamar</a>
                            <a href="{{ route('jobs.edit', $job->id) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-xl text-xs font-medium transition-all">Edit</a>
                            <form method="POST" action="{{ route('jobs.destroy', $job->id) }}" onsubmit="return confirm('Hapus lowongan ini?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-50 hover:bg-red-100 text-red-500 px-4 py-2 rounded-xl text-xs font-medium transition-all">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Lowongan</h3>
            <p class="text-gray-400 text-sm mb-6">Buat lowongan kerja pertama Anda.</p>
            <a href="{{ route('jobs.create') }}" class="inline-block btn-primary text-white px-6 py-2.5 rounded-xl text-sm font-semibold">Buat Lowongan</a>
        </div>
    @endif
@endsection
