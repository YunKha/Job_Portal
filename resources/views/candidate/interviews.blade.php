@extends('layouts.app')
@section('title', 'Interview Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-8">Jadwal Interview</h1>

    @if($interviews->count() > 0)
        <div class="space-y-4">
            @foreach($interviews as $interview)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 p-5 sm:p-6 card-hover overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <h3 class="font-bold text-gray-900 truncate">{{ $interview->application->job->title }}</h3>
                            <p class="text-sm text-gray-400">{{ $interview->application->job->company->name ?? 'Pertamina' }}</p>
                        </div>
                        <div class="flex flex-col items-start sm:items-end gap-1.5">
                            <span class="inline-flex items-center gap-1.5 bg-purple-50 text-purple-700 px-3 py-1.5 rounded-full text-xs font-semibold ring-1 ring-purple-100">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $interview->scheduled_at->format('d M Y, H:i') }}
                            </span>
                            @if($interview->location)
                                <span class="text-xs text-gray-500 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    {{ $interview->location }}
                                </span>
                            @endif
                            @if($interview->meeting_link)
                                <a href="{{ $interview->meeting_link }}" target="_blank" class="text-xs text-accent hover:underline font-medium flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    Meeting Link
                                </a>
                            @endif
                        </div>
                    </div>
                    @if($interview->interviewer || $interview->notes)
                        <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap gap-4 text-xs text-gray-500">
                            @if($interview->interviewer)<span>👤 {{ $interview->interviewer }}</span>@endif
                            @if($interview->notes)<span>📝 {{ $interview->notes }}</span>@endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $interviews->links() }}</div>
    @else
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 sm:p-20 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Interview</h3>
            <p class="text-gray-400 text-sm">Jadwal interview akan muncul di sini.</p>
        </div>
    @endif
</div>
@endsection
