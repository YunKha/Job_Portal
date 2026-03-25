@extends('layouts.app')
@section('title', 'Lamar - ' . $job->title)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('jobs.show', $job->id) }}" class="hover:text-primary transition-colors">{{ $job->title }}</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        <span class="text-gray-600">Lamar</span>
    </nav>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="h-1 bg-gradient-to-r from-secondary to-secondary-light"></div>
        <div class="p-6 sm:p-8">
            <h1 class="text-2xl font-extrabold text-gray-900 mb-1.5">Lamar Posisi</h1>
            <p class="text-gray-500 text-sm mb-8">{{ $job->title }} — {{ $job->company->name ?? 'Pertamina' }}</p>

            <form method="POST" action="{{ route('applications.store', $job->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <div>
                    <label for="cover_letter" class="block text-sm font-semibold text-gray-700 mb-2">Cover Letter</label>
                    <textarea id="cover_letter" name="cover_letter" rows="5" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" placeholder="Tuliskan motivasi dan pengalaman relevan Anda...">{{ old('cover_letter') }}</textarea>
                    @error('cover_letter') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div x-data="{ useProfileCv: {{ $candidate->resume_file ? 'true' : 'false' }} }">
                    @if($candidate->resume_file)
                        <div class="bg-primary-50 border border-primary-200/50 rounded-xl p-4 mb-4">
                            <label class="flex items-center gap-3 cursor-pointer group">
                                <input type="checkbox" name="use_profile_cv" value="1" x-model="useProfileCv" class="w-4 h-4 rounded-md border-gray-300 text-primary focus:ring-primary/20">
                                <div>
                                    <span class="text-sm font-semibold text-primary-600 block">Gunakan CV dari profil</span>
                                    <span class="text-[11px] text-primary/50">{{ basename($candidate->resume_file) }}</span>
                                </div>
                            </label>
                        </div>
                    @endif
                    <div x-show="!useProfileCv" x-transition>
                        <label for="resume" class="block text-sm font-semibold text-gray-700 mb-2">Upload CV</label>
                        <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:cursor-pointer file:transition-all">
                        <p class="text-[11px] text-gray-400 mt-1.5">PDF, DOC, DOCX — Maks 5MB</p>
                        @error('resume') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                    </div>
                </div>

                <button type="submit" class="w-full btn-secondary text-white py-4 rounded-xl font-semibold text-sm shadow-xl inline-flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Kirim Lamaran
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
