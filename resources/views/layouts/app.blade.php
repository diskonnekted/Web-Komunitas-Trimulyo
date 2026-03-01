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

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @php
            $manifestPath = public_path('build/manifest.json');
            if (file_exists($manifestPath)) {
                $manifest = json_decode(file_get_contents($manifestPath), true);
                $css = $manifest['resources/css/app.css']['file'] ?? null;
                $js = $manifest['resources/js/app.js']['file'] ?? null;
                if ($css) {
                    echo '<link rel="stylesheet" href="' . asset('build/' . $css) . '">';
                }
                if ($js) {
                    echo '<script type="module" src="' . asset('build/' . $js) . '"></script>';
                }
            }
        @endphp

        <!-- PWA Manifest -->
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#0f766e">
        <link rel="apple-touch-icon" href="{{ asset('logo.webp') }}">

        <!-- Dynamic Theme Styles -->
        @php
            echo '<' . 'style>:root { ' . $themeCss . ' }<' . '/style>';
        @endphp
    </head>
    <body class="font-sans antialiased">
        @php $isHome = request()->routeIs('home'); @endphp
        <div class="{{ $isHome ? 'bg-white flex flex-col' : 'min-h-screen bg-gray-100 flex flex-col' }}">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-grow">
                {{ $slot ?? '' }}
                @yield('content')
            </main>

            <div class="hidden md:block">
                @include('layouts.footer')
            </div>
            
            <!-- Bottom Navigation for Mobile -->
            @include('layouts.bottom-nav')
            
            <!-- PWA Install Prompt -->
            @include('components.pwa-install-prompt')
        </div>
        
        <!-- PWA Scripts -->
        <script>
            // Service Worker Registration
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js').then(function(registration) {
                        console.log('ServiceWorker registration successful with scope: ', registration.scope);
                    }, function(err) {
                        console.log('ServiceWorker registration failed: ', err);
                    });
                });
            }

            // PWA Install Prompt Logic
            let deferredPrompt;
            const installPopup = document.getElementById('pwa-install-popup');
            const installBtn = document.getElementById('pwa-install-btn');
            const dismissBtn = document.getElementById('pwa-dismiss-btn');
            const mobileInstallBtn = document.getElementById('mobile-install-btn');
            const centerNavItem = document.getElementById('center-nav-item');

            window.addEventListener('beforeinstallprompt', (e) => {
                // Prevent Chrome 67 and earlier from automatically showing the prompt
                e.preventDefault();
                // Stash the event so it can be triggered later.
                deferredPrompt = e;
                
                // Show the install popup
                if (!localStorage.getItem('pwa-prompt-dismissed')) {
                    installPopup.classList.remove('hidden');
                }
                
                // Show mobile install button in bottom nav
                if (mobileInstallBtn && centerNavItem) {
                    mobileInstallBtn.classList.remove('hidden');
                    // Optional: hide center item or keep both, depending on space
                    // centerNavItem.classList.add('hidden'); 
                }
            });

            if (installBtn) {
                installBtn.addEventListener('click', async () => {
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        const { outcome } = await deferredPrompt.userChoice;
                        console.log(`User response to the install prompt: ${outcome}`);
                        deferredPrompt = null;
                        installPopup.classList.add('hidden');
                    }
                });
            }
            
            if (mobileInstallBtn) {
                mobileInstallBtn.addEventListener('click', async () => {
                    if (deferredPrompt) {
                        deferredPrompt.prompt();
                        const { outcome } = await deferredPrompt.userChoice;
                        console.log(`User response to the install prompt: ${outcome}`);
                        deferredPrompt = null;
                    }
                });
            }

            if (dismissBtn) {
                dismissBtn.addEventListener('click', () => {
                    installPopup.classList.add('hidden');
                    // Remember dismissal for a session or persistent
                    localStorage.setItem('pwa-prompt-dismissed', 'true');
                });
            }
        </script>
    </body>
</html>
