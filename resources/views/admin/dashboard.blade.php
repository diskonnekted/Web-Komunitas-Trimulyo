<x-admin-layout>
    <x-slot name="header"></x-slot>

    <!-- Welcome Section -->
    <div class="mb-8 bg-gradient-to-r from-gray-900 to-teal-800 rounded-2xl p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1/2 bg-white/5 skew-x-12 transform origin-bottom-left"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between gap-6">
                <div class="max-w-2xl">
                    <h1 class="text-3xl font-bold mb-2 text-white">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    <p class="text-gray-100 text-lg">
                        Ini adalah pusat kontrol Anda. Pantau perkembangan komunitas, kelola kegiatan, dan sajikan berita terbaru untuk warga Kalurahan Trimulyo.
                    </p>
                    <div class="mt-4 flex items-center gap-3">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20 text-white ring-1 ring-white/30 backdrop-blur-sm">
                            {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin Komunitas' }}
                        </span>
                        <span class="text-sm text-gray-100/90">
                            {{ auth()->user()->email }}
                        </span>
                    </div>
                </div>
                <img src="{{ asset('logo.webp') }}" alt="Trimulyo" class="hidden md:block h-32 md:h-36 lg:h-40 w-auto opacity-90 drop-shadow-xl pointer-events-none select-none flex-shrink-0 self-center">
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card 1: Communities -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-teal-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-teal-100 text-teal-600 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-teal-600 bg-teal-50 px-2 py-1 rounded-full">+{{ \App\Models\Community::where('created_at', '>=', now()->subDays(7))->count() }} minggu ini</span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Komunitas</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\Community::count() }}</p>
            </div>
        </div>

        <!-- Card 2: Activities -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-yellow-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-yellow-100 text-yellow-600 group-hover:bg-yellow-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">Coming Soon</span>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Kegiatan Mendatang</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\Activity::where('date', '>=', now())->count() }}</p>
            </div>
        </div>

        <!-- Card 3: News -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-blue-100 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Berita</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\News::count() }}</p>
            </div>
        </div>

        <!-- Card 4: Views -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-in-out"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-purple-100 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Pembaca</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ \App\Models\News::sum('views') }}</p>
            </div>
        </div>
    </div>

    <!-- Recent Activities Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-charcoal-blue-800">Aktivitas Terbaru</h3>
                <p class="text-sm text-gray-500">Daftar kegiatan yang baru saja ditambahkan</p>
            </div>
            <a href="{{ route('admin.activities.index') }}" class="text-sm font-medium text-verdigris-600 hover:text-verdigris-700 hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Kegiatan</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Lokasi</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Komunitas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse(\App\Models\Activity::latest()->take(5)->get() as $activity)
                    <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                        <td class="px-8 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-tuscan-sun-100 flex items-center justify-center text-tuscan-sun-600 mr-3">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="text-sm font-semibold text-charcoal-blue-900">{{ $activity->title }}</div>
                            </div>
                        </td>
                        <td class="px-8 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500 bg-gray-100 px-2 py-1 rounded-md inline-block">
                                {{ \Carbon\Carbon::parse($activity->date)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-8 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-600 flex items-center">
                                <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                {{ Str::limit($activity->location, 20) }}
                            </div>
                        </td>
                        <td class="px-8 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-verdigris-100 text-verdigris-800 border border-verdigris-200">
                                {{ $activity->community->name ?? 'Umum' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-8 text-center text-gray-500">
                            Belum ada aktivitas yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
