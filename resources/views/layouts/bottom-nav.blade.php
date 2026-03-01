<div x-data="{ show: window.innerWidth < 768 }"
     x-init="window.addEventListener('resize', () => show = window.innerWidth < 768)"
     x-show="show"
     style="display: none;"
     class="fixed bottom-0 left-0 z-40 w-full h-16 bg-white border-t border-gray-200 md:hidden shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
    <div class="grid h-full max-w-lg grid-cols-5 mx-auto font-medium">
        <a href="{{ route('home') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('home') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('home') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('home') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Beranda</span>
        </a>
        
        <a href="{{ route('communities.index') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('communities.*') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('communities.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('communities.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Komunitas</span>
        </a>

        <!-- Install PWA Button (Visible only if installable) -->
        <button id="mobile-install-btn" class="hidden inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group text-gray-500">
            <div class="p-2 bg-verdigris-100 rounded-full mb-1 group-hover:bg-verdigris-200 transition-colors">
                <svg class="w-6 h-6 text-verdigris-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
            </div>
            <span class="text-xs text-verdigris-600 font-semibold">Install</span>
        </button>

        <!-- Placeholder for center button if not installable (or generic action) -->
        <a href="{{ route('activities.index') }}" id="center-nav-item" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('activities.*') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('activities.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('activities.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Kegiatan</span>
        </a>

        <a href="{{ route('news.index') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('news.*') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('news.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('news.*') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Berita</span>
        </a>

        @auth
        <a href="{{ route('dashboard') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('dashboard') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('dashboard') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('dashboard') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Akun</span>
        </a>
        @else
        <a href="{{ route('login') }}" class="inline-flex flex-col items-center justify-center px-5 hover:bg-gray-50 group {{ request()->routeIs('login') ? 'text-verdigris-600' : 'text-gray-500' }}">
            <svg class="w-6 h-6 mb-1 {{ request()->routeIs('login') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
            </svg>
            <span class="text-xs {{ request()->routeIs('login') ? 'text-verdigris-600' : 'text-gray-500 group-hover:text-verdigris-600' }}">Masuk</span>
        </a>
        @endauth
    </div>
</div>
