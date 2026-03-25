@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-8">Edit Profil</h1>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="h-1 bg-gradient-to-r from-primary to-accent"></div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('candidate.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Telepon</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $candidate->phone) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="08xxxxxxxxxx">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $candidate->address) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Jakarta Selatan">
                    </div>
                </div>
                <div>
                    <label for="education" class="block text-sm font-semibold text-gray-700 mb-2">Pendidikan</label>
                    <textarea id="education" name="education" rows="3" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" placeholder="S1 Teknik Informatika — Universitas Indonesia">{{ old('education', $candidate->education) }}</textarea>
                </div>
                <div>
                    <label for="experience" class="block text-sm font-semibold text-gray-700 mb-2">Pengalaman</label>
                    <textarea id="experience" name="experience" rows="3" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" placeholder="3 tahun — Software Engineer di PT XYZ">{{ old('experience', $candidate->experience) }}</textarea>
                </div>
                <div>
                    <label for="skills" class="block text-sm font-semibold text-gray-700 mb-2">Skills</label>
                    <input type="text" id="skills" name="skills" value="{{ old('skills', $candidate->skills) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="PHP, Laravel, JavaScript, React...">
                </div>
                <div>
                    <label for="resume_file" class="block text-sm font-semibold text-gray-700 mb-2">Upload CV</label>
                    @if($candidate->resume_file)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <span class="text-xs text-emerald-700 font-medium">CV tersimpan: {{ basename($candidate->resume_file) }}</span>
                        </div>
                    @endif
                    <div class="relative">
                        <input type="file" id="resume_file" name="resume_file" accept=".pdf,.doc,.docx" class="input-field w-full rounded-xl px-4 py-3 text-sm bg-gray-50/50 file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:cursor-pointer file:transition-all">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1.5">Format: PDF, DOC, DOCX. Maksimal 5MB</p>
                    @error('resume_file') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                    <button type="submit" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm shadow-xl">Simpan Perubahan</button>
                    <a href="{{ route('candidate.profile') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3.5 rounded-xl font-medium text-sm text-center transition-all">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
