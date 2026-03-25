@extends('layouts.recruiter')
@section('title', 'Buat Job Baru')
@section('page-title', 'Buat Job Baru')
@section('page-subtitle', 'Tambahkan lowongan pekerjaan')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="h-1 bg-gradient-to-r from-primary to-accent"></div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('jobs.store') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Pekerjaan</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="e.g. Senior Software Engineer" required>
                    @error('title') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" placeholder="Deskripsikan tanggung jawab, kualifikasi, dan benefit..." required>{{ old('description') }}</textarea>
                    @error('description') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Jakarta">
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">Tipe Pekerjaan</label>
                        <select id="type" name="type" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer" required>
                            @foreach(['full-time' => 'Full Time', 'part-time' => 'Part Time', 'contract' => 'Contract', 'internship' => 'Internship'] as $val => $label)
                                <option value="{{ $val }}" {{ old('type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="experience_level" class="block text-sm font-semibold text-gray-700 mb-2">Level Pengalaman</label>
                        <select id="experience_level" name="experience_level" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer" required>
                            @foreach(['entry' => 'Entry', 'junior' => 'Junior', 'mid' => 'Mid', 'senior' => 'Senior', 'lead' => 'Lead'] as $val => $label)
                                <option value="{{ $val }}" {{ old('experience_level') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-semibold text-gray-700 mb-2">Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="salary_min" class="block text-sm font-semibold text-gray-700 mb-2">Gaji Min (Rp)</label>
                        <input type="number" id="salary_min" name="salary_min" value="{{ old('salary_min') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="5000000">
                    </div>
                    <div>
                        <label for="salary_max" class="block text-sm font-semibold text-gray-700 mb-2">Gaji Max (Rp)</label>
                        <input type="number" id="salary_max" name="salary_max" value="{{ old('salary_max') }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="15000000">
                    </div>
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none appearance-none cursor-pointer">
                        <option value="open" {{ old('status') === 'open' ? 'selected' : '' }}>🟢 Open</option>
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>⚪ Draft</option>
                    </select>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                    <button type="submit" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm shadow-xl">Simpan Lowongan</button>
                    <a href="{{ route('recruiter.jobs') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3.5 rounded-xl font-medium text-sm text-center transition-all">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
