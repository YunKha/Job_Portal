@extends('layouts.recruiter')
@section('title', 'Edit Job')
@section('page-title', 'Edit Job')
@section('page-subtitle', 'Perbarui informasi lowongan')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100/80 overflow-hidden">
        <div class="h-1 bg-gradient-to-r from-primary to-accent"></div>
        <div class="p-6 sm:p-8">
            <form method="POST" action="{{ route('jobs.update', $job->id) }}" class="space-y-6">
                @csrf @method('PUT')
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Pekerjaan</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $job->title) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" required>
                    @error('title') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea id="description" name="description" rows="6" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none resize-y" required>{{ old('description', $job->description) }}</textarea>
                    @error('description') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location', $job->location) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none">
                    </div>
                    <div>
                        <label for="type" class="block text-sm font-semibold text-gray-700 mb-2">Tipe Pekerjaan</label>
                        <select id="type" name="type" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none appearance-none cursor-pointer" required>
                            @foreach(['full-time' => 'Full Time', 'part-time' => 'Part Time', 'contract' => 'Contract', 'internship' => 'Internship'] as $val => $label)
                                <option value="{{ $val }}" {{ old('type', $job->type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="experience_level" class="block text-sm font-semibold text-gray-700 mb-2">Level Pengalaman</label>
                        <select id="experience_level" name="experience_level" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none appearance-none cursor-pointer" required>
                            @foreach(['entry', 'junior', 'mid', 'senior', 'lead'] as $e)
                                <option value="{{ $e }}" {{ old('experience_level', $job->experience_level) === $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-semibold text-gray-700 mb-2">Deadline</label>
                        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="salary_min" class="block text-sm font-semibold text-gray-700 mb-2">Gaji Min (Rp)</label>
                        <input type="number" id="salary_min" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none">
                    </div>
                    <div>
                        <label for="salary_max" class="block text-sm font-semibold text-gray-700 mb-2">Gaji Max (Rp)</label>
                        <input type="number" id="salary_max" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none">
                    </div>
                </div>
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select id="status" name="status" class="input-field w-full rounded-xl px-4 py-3.5 text-sm bg-gray-50/50 outline-none appearance-none cursor-pointer">
                        @foreach(['open' => '🟢 Open', 'closed' => '🔴 Closed', 'draft' => '⚪ Draft'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', $job->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-100">
                    <button type="submit" class="btn-primary text-white px-8 py-3.5 rounded-xl font-semibold text-sm shadow-xl">Update Lowongan</button>
                    <a href="{{ route('recruiter.jobs') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-8 py-3.5 rounded-xl font-medium text-sm text-center transition-all">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
