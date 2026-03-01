<footer class="bg-charcoal-blue-900 text-white border-t border-verdigris-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Brand & Description -->
            <div class="flex flex-col space-y-4">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('logo.webp') }}" alt="Logo Kalurahan Trimulyo" class="w-12 h-12 object-contain drop-shadow-md">
                    <div class="flex flex-col">
                        <span class="font-bold text-xl text-tuscan-sun-100 leading-none tracking-wide">Web Komunitas</span>
                        <span class="text-sm font-medium text-tuscan-sun-200 tracking-wider uppercase">Kalurahan Trimulyo</span>
                    </div>
                </div>
                <p class="text-charcoal-blue-100 text-sm leading-relaxed max-w-md">
                    Wadah digital resmi untuk memberdayakan dan menghubungkan berbagai komunitas positif di lingkungan Kalurahan Trimulyo. Mari berkolaborasi untuk kemajuan bersama.
                </p>
            </div>

            <!-- Address & Contact -->
            <div class="flex flex-col space-y-4 md:items-end md:text-right">
                <h3 class="text-lg font-bold text-tuscan-sun-500 uppercase tracking-wider">Sekretariat</h3>
                <div class="text-charcoal-blue-100 text-sm space-y-1">
                    <p class="font-semibold text-base mb-1">Kantor Kalurahan Trimulyo</p>
                    <p>Kalurahan Trimulyo, Kapanewon Sleman,</p>
                    <p>Kabupaten Sleman, Daerah Istimewa Yogyakarta</p>
                    <p>55513</p>
                </div>
            </div>
        </div>

        <div class="border-t border-verdigris-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-charcoal-blue-300">
            <p>&copy; {{ date('Y') }} Komunitas Kalurahan Trimulyo. All rights reserved.</p>
            <div class="mt-4 md:mt-0">
                <span class="mr-1">Developed by</span>
                <a href="https://www.clasnet.co.id" target="_blank" rel="noopener noreferrer" class="text-tuscan-sun-500 hover:text-tuscan-sun-300 font-bold transition-colors">
                    Clasnet
                </a>
            </div>
        </div>
    </div>
</footer>