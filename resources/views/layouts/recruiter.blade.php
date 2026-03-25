<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50/80 font-sans text-gray-800 min-h-screen antialiased" x-data="{ sidebarOpen: true, mobileSidebar: false }">

    <div class="flex min-h-screen">
        {{-- Desktop Sidebar --}}
        <aside class="hidden lg:flex flex-col bg-gradient-to-b from-primary-800 via-primary to-primary-light text-white w-[272px] min-h-screen shrink-0 transition-all duration-500 relative overflow-hidden"
               :class="{ 'lg:w-20': !sidebarOpen, 'lg:w-[272px]': sidebarOpen }">
            {{-- Decorative Blobs --}}
            <div class="absolute -top-20 -right-20 w-48 h-48 bg-accent/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 -left-10 w-32 h-32 bg-secondary/10 rounded-full blur-3xl"></div>

            {{-- Logo --}}
            <div class="p-5 border-b border-white/10 relative z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg shrink-0">
                        <span class="text-primary font-extrabold text-xl">P</span>
                    </div>
                    <div x-show="sidebarOpen" x-transition.opacity class="overflow-hidden">
                        <span class="font-bold text-lg block leading-tight whitespace-nowrap">Pertamina</span>
                        <span class="text-accent text-[10px] font-medium tracking-[0.2em] uppercase whitespace-nowrap">Recruiter Panel</span>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 p-4 space-y-1.5 relative z-10">
                <p x-show="sidebarOpen" class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/30">Menu Utama</p>

                <a href="{{ route('recruiter.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all duration-200 group {{ request()->routeIs('recruiter.dashboard') ? 'bg-white/15 text-white shadow-lg shadow-white/5' : 'text-white/60 hover:bg-white/8 hover:text-white' }}" title="Dashboard">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
                </a>

                <a href="{{ route('recruiter.jobs') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all duration-200 group {{ request()->routeIs('recruiter.jobs') ? 'bg-white/15 text-white shadow-lg shadow-white/5' : 'text-white/60 hover:bg-white/8 hover:text-white' }}" title="Kelola Jobs">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Kelola Jobs</span>
                </a>

                <a href="{{ route('jobs.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all duration-200 group {{ request()->routeIs('jobs.create') ? 'bg-white/15 text-white shadow-lg shadow-white/5' : 'text-white/60 hover:bg-white/8 hover:text-white' }}" title="Buat Job Baru">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Buat Job Baru</span>
                </a>

                <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all duration-200 text-white/60 hover:bg-white/8 hover:text-white" title="Notifikasi">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Notifikasi</span>
                    @php $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="bg-secondary text-white text-[10px] min-w-[20px] h-5 flex items-center justify-center rounded-full font-bold ml-auto">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                    @endif
                </a>

                <div class="pt-4" x-show="sidebarOpen">
                    <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.2em] text-white/30">Lainnya</p>
                </div>

                <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition-all duration-200 text-white/60 hover:bg-white/8 hover:text-white" title="Halaman Utama">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Halaman Utama</span>
                </a>
            </nav>

            {{-- User Card --}}
            <div class="p-4 border-t border-white/10 relative z-10">
                <div class="flex items-center gap-3" x-show="sidebarOpen">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-accent-light flex items-center justify-center text-sm font-bold text-white shadow-lg shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/40 capitalize flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                            {{ auth()->user()->role }}
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full flex items-center justify-center gap-2 text-sm text-white/50 hover:text-white py-2.5 rounded-xl hover:bg-white/10 transition-all"
                            :class="{ 'justify-center': !sidebarOpen }">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span x-show="sidebarOpen">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Sidebar Overlay --}}
        <div x-show="mobileSidebar" x-cloak @click="mobileSidebar = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-end="opacity-0"
             class="lg:hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-40"></div>

        {{-- Mobile Sidebar --}}
        <aside x-show="mobileSidebar" x-cloak
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-end="-translate-x-full"
               class="lg:hidden fixed left-0 top-0 bottom-0 w-72 bg-gradient-to-b from-primary-800 via-primary to-primary-light text-white z-50 shadow-2xl overflow-y-auto">
            <div class="p-5 flex items-center justify-between border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-primary font-extrabold text-xl">P</span>
                    </div>
                    <div>
                        <span class="font-bold text-lg block leading-tight">Pertamina</span>
                        <span class="text-accent text-[10px] font-medium tracking-[0.2em] uppercase">Recruiter</span>
                    </div>
                </div>
                <button @click="mobileSidebar = false" class="text-white/60 hover:text-white p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <nav class="p-4 space-y-1.5">
                <a href="{{ route('recruiter.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium {{ request()->routeIs('recruiter.dashboard') ? 'bg-white/15 text-white' : 'text-white/60 hover:bg-white/8 hover:text-white' }} transition-all">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('recruiter.jobs') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium {{ request()->routeIs('recruiter.jobs') ? 'bg-white/15 text-white' : 'text-white/60 hover:bg-white/8 hover:text-white' }} transition-all">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>
                    Kelola Jobs
                </a>
                <a href="{{ route('jobs.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-white/60 hover:bg-white/8 hover:text-white transition-all">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path></svg>
                    Buat Job Baru
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium text-white/60 hover:bg-white/8 hover:text-white transition-all">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path></svg>
                    Notifikasi
                </a>
            </nav>
            <div class="p-4 border-t border-white/10 mt-auto">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent to-accent-light flex items-center justify-center text-sm font-bold text-white shadow-lg">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div><p class="text-sm font-semibold">{{ auth()->user()->name }}</p><p class="text-xs text-white/40 capitalize">{{ auth()->user()->role }}</p></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full text-left text-sm text-white/50 hover:text-white py-2 transition">Logout</button></form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-h-screen min-w-0">
            {{-- Top Bar --}}
            <header class="bg-white/80 backdrop-blur-xl border-b border-gray-200/60 px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button @click="mobileSidebar = true" class="lg:hidden text-gray-500 hover:text-primary p-1.5 rounded-xl hover:bg-gray-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:block text-gray-400 hover:text-primary p-1.5 rounded-xl hover:bg-gray-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-gray-400 hidden sm:block">@yield('page-subtitle', 'Selamat datang kembali')</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('notifications.index') }}" class="relative text-gray-400 hover:text-primary p-2 rounded-xl hover:bg-gray-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"></path></svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-0.5 right-0.5 bg-secondary text-white text-[9px] min-w-[16px] h-4 flex items-center justify-center rounded-full font-bold">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </a>
                    <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-gray-200">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-accent to-accent-light flex items-center justify-center text-xs font-bold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <span class="text-sm font-medium text-gray-700 max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition>
                    <div class="bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-5 py-4 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg></div>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 p-1 rounded-lg hover:bg-emerald-100 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition>
                    <div class="bg-red-50 border border-red-200/80 text-red-800 px-5 py-4 rounded-2xl flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center shrink-0"><svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg></div>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                        <button @click="show = false" class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-100 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                    </div>
                </div>
            @endif

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</body>
</html>
