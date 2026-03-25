@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="min-h-[85vh] flex items-center justify-center py-12 px-4 relative overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 bg-gradient-to-br from-primary-50/50 via-transparent to-accent/5"></div>
    <div class="absolute -top-40 -left-40 w-80 h-80 bg-primary/5 rounded-full blur-3xl animate-float"></div>
    <div class="absolute -bottom-32 -right-32 w-72 h-72 bg-accent/10 rounded-full blur-3xl animate-float-delayed"></div>

    <div class="w-full max-w-md relative z-10 animate-slide-up">
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-primary/5 border border-white/80 p-8 sm:p-10">

            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="relative inline-block">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-primary-light rounded-2xl flex items-center justify-center mx-auto shadow-xl shadow-primary/20 -rotate-3 hover:rotate-0 transition-transform duration-500">
                        <span class="text-white font-extrabold text-2xl">P</span>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-400 rounded-full border-3 border-white"></div>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-5">Selamat Datang!</h2>
                <p class="text-gray-500 text-sm mt-2">Login ke akun Pertamina Careers Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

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
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative" x-data="{ show: false }">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input :type="show ? 'text' : 'password'" id="password" name="password" class="input-field w-full rounded-xl pl-11 pr-12 py-3.5 text-sm bg-gray-50/50 focus:bg-white outline-none" placeholder="Masukkan password" required>
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                    @error('password') <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded-md border-gray-300 text-primary focus:ring-primary/20 transition">
                        <span class="text-sm text-gray-600 group-hover:text-gray-800 transition">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full btn-primary text-white py-4 rounded-xl font-semibold text-sm shadow-xl">
                    Masuk
                </button>
            </form>

            <div class="relative mt-8">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                <div class="relative flex justify-center"><span class="bg-white/80 px-4 text-xs text-gray-400">atau</span></div>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary font-bold hover:text-primary-light transition-colors">Daftar sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
