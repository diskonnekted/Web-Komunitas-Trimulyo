<div id="pwa-install-popup" class="hidden fixed top-0 left-0 w-full z-50 p-4 animate-slide-down">
    <div class="bg-white rounded-xl shadow-2xl border-l-4 border-verdigris-500 p-4 flex items-center justify-between max-w-md mx-auto">
        <div class="flex items-center space-x-3">
            <div class="bg-verdigris-100 p-2 rounded-lg">
                <img src="{{ asset('logo.webp') }}" alt="App Logo" class="w-8 h-8 object-contain">
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-sm">Install Aplikasi Trimulyo</h3>
                <p class="text-xs text-gray-500">Akses lebih cepat & offline</p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <button id="pwa-dismiss-btn" class="text-gray-400 hover:text-gray-600 p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <button id="pwa-install-btn" class="bg-verdigris-600 text-white text-xs font-bold px-3 py-2 rounded-lg hover:bg-verdigris-700 transition shadow-sm">
                Install
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes slide-down {
        from { transform: translateY(-100%); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .animate-slide-down {
        animation: slide-down 0.5s ease-out forwards;
    }
</style>