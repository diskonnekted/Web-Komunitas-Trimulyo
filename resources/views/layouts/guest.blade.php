<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @php
            $currentTheme = \App\Models\AppSetting::where('key', 'app_theme')->value('value') ?? 'default';
            $themeCss = \App\Services\ThemeService::getCssVariables($currentTheme);
        @endphp
        @php
            echo '<' . 'style>:root { ' . $themeCss . ' }<' . '/style>';
        @endphp
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="flex flex-col items-center mb-6">
                <a href="/">
                    <img src="{{ asset('logo.webp') }}" alt="Logo Trimulyo" class="w-24 h-24 object-contain drop-shadow-md transition-transform hover:scale-105">
                </a>
                <h2 class="mt-4 text-center text-xl font-bold text-gray-700 tracking-wide">
                    Web Komunitas Kalurahan Trimulyo
                </h2>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
