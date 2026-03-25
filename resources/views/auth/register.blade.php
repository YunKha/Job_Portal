@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center py-12 px-4 relative overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 bg-gradient-to-br from-primary-50/50 via-transparent to-accent/5"></div>
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-accent/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-primary/5 rounded-full blur-3xl animate-float-delayed"></div>

    <div class="w-full max-w-lg relative z-10 animate-slide-up">
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-primary/5 border border-white/80 p-8 sm:p-10">

            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-primary-light rounded-2xl flex items-center justify-center mx-auto shadow-xl shadow-primary/20 rotate-3 hover:rotate-0 transition-transform duration-500">
                        <span class="text-white font-extrabold text-2xl">P</span>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-accent rounded-full border-3 border-white"></div>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-5">Buat Akun Baru</h2>
                <p class="text-gray-500 text-sm mt-2">Mulai perjalanan karir impianmu bersama Pertamina</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="input-field w-full rounded-xl pl-11 pr-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Masukkan nama lengkap" required>
                    </div>
                    @error('name') <p class="text-xs text-red-500 mt-1.5 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="input-field w-full rounded-xl pl-11 pr-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="contoh@email.com" required>
                    </div>
                    @error('email') <p class="text-xs text-red-500 mt-1.5 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2">Daftar Sebagai</label>
                    <div class="grid grid-cols-2 gap-3" x-data="{ role: '{{ old('role', 'candidate') }}' }">
                        <label @click="role = 'candidate'" class="relative cursor-pointer">
                            <input type="radio" name="role" value="candidate" x-model="role" class="sr-only">
                            <div class="border-2 rounded-xl p-4 text-center transition-all duration-200"
                                 :class="role === 'candidate' ? 'border-primary bg-primary-50/50 shadow-lg shadow-primary/10' : 'border-gray-200 hover:border-gray-300 bg-gray-50/50'">
                                <div class="w-10 h-10 mx-auto rounded-xl flex items-center justify-center mb-2"
                                     :class="role === 'candidate' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <p class="text-sm font-semibold" :class="role === 'candidate' ? 'text-primary' : 'text-gray-700'">Kandidat</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Pencari kerja</p>
                            </div>
                        </label>
                        <label @click="role = 'recruiter'" class="relative cursor-pointer">
                            <input type="radio" name="role" value="recruiter" x-model="role" class="sr-only">
                            <div class="border-2 rounded-xl p-4 text-center transition-all duration-200"
                                 :class="role === 'recruiter' ? 'border-primary bg-primary-50/50 shadow-lg shadow-primary/10' : 'border-gray-200 hover:border-gray-300 bg-gray-50/50'">
                                <div class="w-10 h-10 mx-auto rounded-xl flex items-center justify-center mb-2"
                                     :class="role === 'recruiter' ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500'">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-sm font-semibold" :class="role === 'recruiter' ? 'text-primary' : 'text-gray-700'">Recruiter</p>
                                <p class="text-[11px] text-gray-400 mt-0.5">Perekrut</p>
                            </div>
                        </label>
                    </div>
                    @error('role') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative" x-data="{ show: false }">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input :type="show ? 'text' : 'password'" id="password" name="password" class="input-field w-full rounded-xl pl-11 pr-12 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Minimal 8 karakter" required>
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                    @error('password') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="input-field w-full rounded-xl pl-11 pr-4 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="w-full btn-primary text-white py-4 rounded-xl font-semibold text-sm shadow-xl">
                    Buat Akun
                </button>
            </form>

            <div class="relative mt-8">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                <div class="relative flex justify-center"><span class="bg-white/80 px-4 text-xs text-gray-400">atau</span></div>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-primary font-bold hover:text-primary-light transition-colors">Login disini</a>
            </p>
        </div>
    </div>
</div>
@endsection
