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
    </head>
    <body class="font-sans antialiased bg-tuscan-sun-50">
        <div class="min-h-screen flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-charcoal-blue-900 text-tuscan-sun-50 flex-shrink-0 hidden md:block">
                <div class="p-6">
                    <h1 class="text-2xl font-bold text-verdigris-400">Admin Panel</h1>
                    <p class="text-sm text-charcoal-blue-300 mt-1">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Community Admin' }}
                    </p>
                </div>

                <nav class="mt-6 px-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                        Dashboard
                    </a>
                    
                    @if(auth()->user()->isSuperAdmin())
                        <div class="pt-4 pb-2">
                            <p class="px-4 text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">Master Data</p>
                        </div>
                        <a href="{{ route('admin.communities.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.communities.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            Communities
                        </a>
                        <a href="{{ route('admin.activities.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.activities.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            Activities (All)
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.members.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            Members (All)
                        </a>
                        <a href="{{ route('admin.news.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.news.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            News
                        </a>
                        <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-charcoal-blue-800 hover:text-white">
                            Users
                        </a>
                    @else
                        <div class="pt-4 pb-2">
                            <p class="px-4 text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">My Community</p>
                        </div>
                        @if(auth()->user()->community_id)
                        <a href="{{ route('admin.communities.edit', auth()->user()->community_id) }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.communities.edit') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            Profile
                        </a>
                        @endif
                        <a href="{{ route('admin.activities.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.activities.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            My Activities
                        </a>
                        <a href="{{ route('admin.members.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.members.*') ? 'bg-verdigris-600 text-white' : 'hover:bg-charcoal-blue-800 hover:text-white' }}">
                            My Members
                        </a>
                        <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-charcoal-blue-800 hover:text-white">
                            Members
                        </a>
                    @endif

                    <div class="pt-8">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left py-2.5 px-4 rounded transition duration-200 hover:bg-red-600 hover:text-white text-red-400">
                                Logout
                            </button>
                        </form>
                    </div>
                </nav>
            </aside>

            <!-- Mobile Sidebar Overlay (TODO: Implement mobile menu toggle) -->
            
            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- Top Header -->
                <header class="bg-white shadow-sm z-10">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                        <h2 class="font-semibold text-xl text-charcoal-blue-800 leading-tight">
                            {{ $header ?? 'Dashboard' }}
                        </h2>
                        <div class="flex items-center">
                            <span class="mr-4 text-charcoal-blue-600">{{ auth()->user()->name }}</span>
                            <!-- Avatar or Dropdown could go here -->
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-tuscan-sun-50 p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
