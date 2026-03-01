<x-admin-layout>
    <x-slot name="header"></x-slot>

    <div class="mb-6 bg-gradient-to-r from-charcoal-blue-900 via-charcoal-blue-800 to-verdigris-700 rounded-2xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="absolute right-0 top-0 h-full w-1/3 bg-white/10 skew-x-12 transform origin-bottom-left"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-white">Statistik Komunitas</h3>
                <p class="text-sm text-white/80">Ringkasan aktivitas, berita, dan pertumbuhan anggota 12 bulan terakhir.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20 ring-1 ring-white/30">Realtime</span>
                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20 ring-1 ring-white/30">12 Bulan</span>
                <a href="{{ route('admin.statistics.index') }}" class="px-3 py-1 text-xs font-semibold rounded-full bg-white/20 hover:bg-white/30 text-white ring-1 ring-white/30">
                    Reset
                </a>
                @if(auth()->user()->isSuperAdmin())
                <form action="{{ route('admin.statistics.clear_demo') }}" method="POST" onsubmit="return confirm('Bersihkan semua data demo (@demo.local)?')">
                    @csrf
                    <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-full bg-red-500/90 hover:bg-red-600 text-white ring-1 ring-white/30">
                        Bersihkan Data Demo
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-6">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-widest mb-4">5 Komunitas Paling Aktif (30 hari)</h4>
            <ul class="space-y-3">
                @forelse($topActive as $c)
                <li class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-verdigris-500 to-tuscan-sun-400 p-0.5">
                            <div class="h-full w-full rounded-full bg-white flex items-center justify-center text-charcoal-blue-700 text-xs font-bold">
                                {{ substr($c->name, 0, 1) }}
                            </div>
                        </div>
                        <span class="text-sm font-medium text-charcoal-blue-800 truncate">{{ $c->name }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-verdigris-50 text-verdigris-700 border border-verdigris-100">
                        {{ ($c->activities_last30 ?? 0) + ($c->news_last30 ?? 0) }} poin
                    </span>
                </li>
                @empty
                <li class="text-sm text-gray-500">Belum ada data.</li>
                @endforelse
            </ul>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-6">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-widest mb-4">5 Komunitas Kegiatan Terbanyak</h4>
            <ul class="space-y-3">
                @forelse($topActivities as $c)
                <li class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-verdigris-500 to-tuscan-sun-400 p-0.5">
                            <div class="h-full w-full rounded-full bg-white flex items-center justify-center text-charcoal-blue-700 text-xs font-bold">
                                {{ substr($c->name, 0, 1) }}
                            </div>
                        </div>
                        <span class="text-sm font-medium text-charcoal-blue-800 truncate">{{ $c->name }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-tuscan-sun-50 text-charcoal-blue-800 border border-tuscan-sun-100">
                        {{ $c->activities_count }} kegiatan
                    </span>
                </li>
                @empty
                <li class="text-sm text-gray-500">Belum ada data.</li>
                @endforelse
            </ul>
        </div>

        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-6">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-widest mb-4">5 Komunitas Berita Terbanyak</h4>
            <ul class="space-y-3">
                @forelse($topNews as $c)
                <li class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-verdigris-500 to-tuscan-sun-400 p-0.5">
                            <div class="h-full w-full rounded-full bg-white flex items-center justify-center text-charcoal-blue-700 text-xs font-bold">
                                {{ substr($c->name, 0, 1) }}
                            </div>
                        </div>
                        <span class="text-sm font-medium text-charcoal-blue-800 truncate">{{ $c->name }}</span>
                    </div>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-blue-50 text-blue-800 border border-blue-100">
                        {{ $c->news_count }} berita
                    </span>
                </li>
                @empty
                <li class="text-sm text-gray-500">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-6">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-widest mb-4">Total Anggota per Bulan (12 bulan)</h4>
            <div class="relative h-64 md:h-72">
                <canvas id="membersChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>
        <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 p-6">
            <h4 class="text-sm font-bold text-gray-600 uppercase tracking-widest mb-4">Aktivitas vs Berita per Bulan</h4>
            <div class="relative h-64 md:h-72">
                <canvas id="activitiesNewsChart" class="absolute inset-0 w-full h-full"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const membersLabels = @json($membersLabels);
        const membersData = @json($membersData);
        const monthLabels = @json($monthLabels);
        const activitiesData = @json($activitiesData);
        const newsData = @json($newsData);

        const membersCtx = document.getElementById('membersChart').getContext('2d');
        new Chart(membersCtx, {
            type: 'bar',
            data: {
                labels: membersLabels,
                datasets: [{
                    label: 'Total Anggota',
                    data: membersData,
                    backgroundColor: 'rgba(34, 197, 194, 0.6)',
                    borderColor: 'rgba(13, 148, 136, 1)',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } }
            }
        });

        const anCtx = document.getElementById('activitiesNewsChart').getContext('2d');
        new Chart(anCtx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Aktivitas',
                        data: activitiesData,
                        borderColor: 'rgba(59, 130, 246, 1)',
                        backgroundColor: 'rgba(59, 130, 246, 0.2)',
                        tension: 0.3
                    },
                    {
                        label: 'Berita',
                        data: newsData,
                        borderColor: 'rgba(245, 158, 11, 1)',
                        backgroundColor: 'rgba(245, 158, 11, 0.2)',
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true } },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
</x-admin-layout>
