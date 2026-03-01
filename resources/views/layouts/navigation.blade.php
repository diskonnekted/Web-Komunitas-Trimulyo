@php $isHome = request()->routeIs('home'); @endphp
<nav x-data="{ open: false, loginModalOpen: false }"
     class="{{ $isHome
        ? 'absolute top-0 left-0 w-full z-50 text-white bg-charcoal-blue-900/20 backdrop-blur-sm'
        : 'sticky top-0 z-40 bg-charcoal-blue-700 text-white shadow-lg border-b border-verdigris-600' }}">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <img src="{{ asset('logo.webp') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-md">
                        <div class="flex flex-col">
                            <span class="font-bold text-lg text-white leading-none tracking-wide drop-shadow-sm">Web Komunitas</span>
                            <span class="text-xs font-medium text-tuscan-sun-200 tracking-wider uppercase">Kalurahan Trimulyo</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden space-x-4 sm:-my-px sm:ms-10 sm:flex items-center">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Beranda
                    </a>
                    <a href="{{ route('communities.index') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('communities.*') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Komunitas
                    </a>
                    <a href="{{ route('activities.index') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('activities.*') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Kegiatan
                    </a>
                    <a href="{{ route('location.index') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('location.*') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Lokasi
                    </a>
                    <a href="{{ route('galleries.index') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('galleries.*') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Galeri
                    </a>
                    <a href="{{ route('news.index') }}" class="px-3 py-2 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('news.*') ? 'bg-verdigris-600 text-white shadow-sm' : 'text-gray-100 hover:bg-verdigris-600 hover:text-white' }}">
                        Berita
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-tuscan-sun-100 bg-verdigris-700 hover:text-white focus:outline-none transition ease-in-out duration-150 shadow-sm">
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="hover:bg-tuscan-sun-50">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('dashboard')" class="hover:bg-tuscan-sun-50">
                                {{ __('Dashboard') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-tuscan-sun-50 focus:outline-none transition">
                                    {{ __('Log Out') }}
                                </button>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('login') }}"
                           class="text-tuscan-sun-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition-colors hover:bg-verdigris-600/50 focus:outline-none">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-tuscan-sun-500 text-charcoal-blue-700 hover:bg-tuscan-sun-400 px-4 py-2 rounded-lg text-sm font-bold transition-transform transform hover:scale-105 shadow-md">Daftar Komunitas</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-tuscan-sun-100 hover:text-white hover:bg-verdigris-600 focus:outline-none focus:bg-verdigris-600 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-charcoal-blue-800 border-t border-verdigris-600">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Beranda
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('communities.index')" :active="request()->routeIs('communities.*')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Komunitas
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('activities.index')" :active="request()->routeIs('activities.*')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Kegiatan
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('location.index')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Lokasi
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('galleries.index')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Galeri
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('news.index')" :active="request()->routeIs('news.*')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Berita
            </x-responsive-nav-link>
            <x-responsive-nav-link href="#" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                Daftar Komunitas
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-verdigris-600">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-tuscan-sun-100">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-tuscan-sun-200">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('dashboard')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-tuscan-sun-50 hover:bg-verdigris-600 hover:text-white">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-tuscan-sun-50 hover:text-white hover:bg-verdigris-600 hover:border-verdigris-300 transition duration-150 ease-in-out focus:outline-none">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')" class="text-tuscan-sun-50 hover:text-white hover:bg-verdigris-600">
                        {{ __('Log in') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')" class="text-tuscan-sun-50 hover:text-white hover:bg-verdigris-600">
                        {{ __('Register') }}
                    </x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>

    <!-- Login Modal -->
    <div x-show="loginModalOpen" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="loginModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-charcoal-blue-900 bg-opacity-75 transition-opacity backdrop-blur-sm"
                 @click="loginModalOpen = false"
                 aria-hidden="true"></div>

            <!-- Center modal -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Panel -->
            <div x-show="loginModalOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="inline-block align-bottom bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-gray-200">

                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 relative">
                    <button @click="loginModalOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    
                    <div class="sm:flex sm:items-start justify-center">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                            <div class="text-center mb-6">
                                <img src="{{ asset('logo.webp') }}" alt="Logo Trimulyo" class="mx-auto w-20 h-20 object-contain drop-shadow-md mb-3 transition-transform hover:scale-105">
                                <h2 class="text-lg font-bold text-charcoal-blue-800 mb-4 tracking-wide">
                                    Web Komunitas Kalurahan Trimulyo
                                </h2>
                                <h3 class="text-2xl leading-6 font-bold text-charcoal-blue-900" id="modal-title">
                                    Masuk
                                </h3>
                                <p class="mt-2 text-sm text-gray-600">
                                    Silakan masuk ke akun Anda untuk melanjutkan
                                </p>
                            </div>
                            
                            <!-- Login Form -->
                            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                                @csrf
                        
                                <!-- Email Address -->
                                <div>
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                        
                                <!-- Password -->
                                <div class="mt-4">
                                    <x-input-label for="password" :value="__('Password')" />
                        
                                    <x-text-input id="password" class="block mt-1 w-full"
                                                    type="password"
                                                    name="password"
                                                    required autocomplete="current-password" />
                        
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>
                        
                                <!-- Remember Me -->
                                <div class="block mt-4 flex items-center justify-between">
                                    <label for="remember_me" class="inline-flex items-center">
                                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-verdigris-600 shadow-sm focus:ring-verdigris-500" name="remember">
                                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                                    </label>

                                    @if (Route::has('password.request'))
                                        <a class="underline text-sm text-verdigris-600 hover:text-verdigris-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500" href="{{ route('password.request') }}">
                                            {{ __('Forgot password?') }}
                                        </a>
                                    @endif
                                </div>
                        
                                <div class="mt-6">
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-charcoal-blue-900 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-charcoal-blue-800 focus:bg-charcoal-blue-800 active:bg-charcoal-blue-900 focus:outline-none focus:ring-2 focus:ring-verdigris-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        {{ __('Log in') }}
                                    </button>
                                </div>
                                
                                <div class="mt-4 text-center text-sm text-gray-600">
                                    Belum punya akun? 
                                    <a href="{{ route('register') }}" class="font-medium text-verdigris-600 hover:text-verdigris-500">
                                        Daftar sekarang
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
