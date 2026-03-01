@php
    $currentTheme = \App\Models\AppSetting::where('key', 'app_theme')->value('value') ?? 'default';
    $themeCss = \App\Services\ThemeService::getCssVariables($currentTheme);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Dashboard</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Dynamic Theme Styles -->
        @php
            echo '<' . 'style>:root { ' . $themeCss . ' }<' . '/style>';
        @endphp
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
            <!-- Mobile Sidebar Overlay -->
            <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-20 bg-black/50 md:hidden"></div>

            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-72 bg-gradient-to-b from-charcoal-blue-900 to-charcoal-blue-800 text-white transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-auto md:flex-shrink-0 shadow-2xl overflow-hidden">
                <!-- Decorative Circle -->
                <div class="absolute top-0 left-0 -mt-10 -ml-10 w-40 h-40 bg-verdigris-500 rounded-full mix-blend-overlay filter blur-3xl opacity-20"></div>
                <div class="absolute bottom-0 right-0 -mb-10 -mr-10 w-40 h-40 bg-tuscan-sun-500 rounded-full mix-blend-overlay filter blur-3xl opacity-20"></div>

                <div class="p-8 flex items-center gap-3 z-10 relative">
                    <img src="{{ asset('logo.webp') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-lg">
                    <div>
                        <h1 class="text-xl font-bold text-tuscan-sun-100 tracking-wide">Admin Panel</h1>
                    </div>
                </div>

                <nav class="mt-2 px-4 space-y-1.5 z-10 relative">
                    <p class="px-4 py-2 text-xs font-bold text-charcoal-blue-300 uppercase tracking-widest">Menu Utama</p>
                    
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Dashboard
                    </a>
                    
                    <a href="{{ route('admin.statistics.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.statistics.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.statistics.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5a1 1 0 011-1h1a1 1 0 011 1v14h-3V5zM7 9a1 1 0 011-1h1a1 1 0 011 1v10H7V9zM3 13a1 1 0 011-1h1a1 1 0 011 1v6H3v-6zM15 7a1 1 0 011-1h1a1 1 0 011 1v12h-3V7z" />
                        </svg>
                        Statistik
                    </a>
                    
                    @if(auth()->user()->isSuperAdmin())
                        <p class="px-4 py-2 mt-6 text-xs font-bold text-charcoal-blue-300 uppercase tracking-widest">Kelola Data</p>
                        
                        <a href="{{ route('admin.communities.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.communities.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.communities.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Komunitas
                        </a>
                        <a href="{{ route('admin.activities.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.activities.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.activities.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Kegiatan
                        </a>
                        <a href="{{ route('admin.courses.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.courses.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Kursus
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.members.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.members.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Anggota
                        </a>
                        <a href="{{ route('home') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 text-gray-300 hover:bg-white/10 hover:text-white">
                            <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                            </svg>
                            Lihat Web
                        </a>
                        <a href="{{ route('admin.news.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.news.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.news.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            Berita & Artikel
                        </a>

                        <p class="px-4 py-2 mt-6 text-xs font-bold text-charcoal-blue-300 uppercase tracking-widest">Konfigurasi</p>
                        
                        <a href="{{ route('admin.settings.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Pengaturan
                        </a>
                    @else
                        <p class="px-4 py-2 mt-6 text-xs font-bold text-charcoal-blue-300 uppercase tracking-widest">Komunitas Saya</p>
                        
                        @if(auth()->user()->community_id)
                        <a href="{{ route('admin.communities.edit', auth()->user()->community_id) }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.communities.edit') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.communities.edit') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Profil Komunitas
                        </a>
                        @endif
                        <a href="{{ route('admin.activities.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.activities.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.activities.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Kegiatan Saya
                        </a>
                        <a href="{{ route('admin.courses.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.courses.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.courses.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Kursus
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 {{ request()->routeIs('admin.members.*') ? 'bg-verdigris-600 text-white shadow-lg shadow-verdigris-900/50' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                            <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.members.*') ? 'text-white' : 'text-gray-400 group-hover:text-white transition-colors' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Anggota
                        </a>
                        <a href="{{ route('home') }}" class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 text-gray-300 hover:bg-white/10 hover:text-white">
                            <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                            </svg>
                            Lihat Web
                        </a>
                    @endif
                </nav>

                <div class="absolute bottom-0 w-full p-4 bg-charcoal-blue-950/50 backdrop-blur-sm border-t border-charcoal-blue-800">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-tr from-verdigris-500 to-tuscan-sun-400 p-0.5 shadow-inner">
                            <div class="h-full w-full rounded-full bg-white overflow-hidden flex items-center justify-center text-charcoal-blue-700 font-bold">
                                @if(auth()->user()->avatar_url)
                                    <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="h-full w-full rounded-full object-cover">
                                @else
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                @endif
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-charcoal-blue-200 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="group flex items-center w-full px-4 py-2 text-sm font-medium text-red-400 rounded-lg hover:bg-red-500/10 hover:text-red-300 transition-colors">
                            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Sign Out
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
                <!-- Top Header -->
                <header class="bg-white/80 backdrop-blur-md shadow-sm z-20 sticky top-0 border-b border-gray-100">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                        <div class="flex items-center gap-4">
                            <!-- Mobile menu button -->
                            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-charcoal-blue-700 focus:outline-none md:hidden p-2 rounded-md hover:bg-gray-100 transition-colors">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            
                            <h2 class="font-bold text-xl text-charcoal-blue-800 leading-tight tracking-tight">
                                {{ $header ?? 'Dashboard' }}
                            </h2>
                        </div>
                        <div class="flex items-center gap-4"></div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
