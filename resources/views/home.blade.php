@extends('layouts.app')

@section('content')
<div class="relative text-white py-28 md:py-36 overflow-hidden" style="background-image: url('{{ asset('8.jpg') }}'); background-size: cover; background-position: center;">
    <div class="absolute inset-0" style="background: linear-gradient(135deg, var(--color-charcoal-blue-700, #283618) 0%, var(--color-charcoal-blue-900, #111827) 100%); opacity: .35;"></div>
    <div class="absolute w-[600px] h-[600px] rounded-full blur-3xl opacity-12" style="background: radial-gradient(circle at center, var(--color-verdigris-500, #2a9d8f) 0%, transparent 60%); top: -120px; left: -120px;"></div>
    <div class="absolute w-[500px] h-[500px] rounded-full blur-3xl opacity-08" style="background: radial-gradient(circle at center, var(--color-tuscan-sun-400, #fefae0) 0%, transparent 60%); bottom: -120px; right: -120px;"></div>
    <div class="container mx-auto px-6 md:px-8 relative z-10 text-center">
        <div class="text-sm md:text-base mb-2" style="color: var(--color-verdigris-100, #d1fae5);">Selamat Datang di Portal Digital</div>
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight tracking-tight" style="color: var(--color-tuscan-sun-50, #fefae0); text-shadow: 0 2px 20px rgba(0,0,0,0.25);">Wadah Komunitas Digital<br/>Kalurahan Trimulyo</h1>
        <p class="text-lg md:text-2xl mb-10 text-charcoal-blue-100 max-w-3xl mx-auto font-light">Temukan, bergabung, dan berkolaborasi dengan berbagai komunitas positif di lingkungan kita untuk kemajuan bersama.</p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('communities.index') }}" class="px-8 py-3.5 rounded-lg font-bold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition" style="background: linear-gradient(135deg, var(--color-verdigris-500, #2a9d8f), var(--color-verdigris-700, #1f776c)); color: white;">Jelajahi Komunitas</a>
            <a href="#bergabung" class="px-8 py-3.5 rounded-lg font-bold text-lg border hover:shadow-md transition" style="border-color: rgba(255,255,255,0.4); background: rgba(255,255,255,0.08);">Gabung Sekarang</a>
        </div>
    </div>
</div>

<div class="bg-white -mt-10 md:-mt-16 relative z-10">
    <div class="container mx-auto px-6 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="relative p-6 rounded-2xl border border-gray-100 shadow-md hover:shadow-2xl hover:-translate-y-1 transition-transform bg-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1" style="background: linear-gradient(90deg, var(--color-verdigris-400), var(--color-verdigris-600));"></div>
                <div class="absolute -top-8 -right-10 w-40 h-40 rounded-full bg-verdigris-100 blur-2xl opacity-30"></div>
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-sm ring-1 ring-verdigris-300/40" style="background: linear-gradient(135deg, var(--color-verdigris-100), var(--color-verdigris-200)); color: var(--color-verdigris-700);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l9-4 9 4-9 4-9-4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 17l9-4 9 4"/></svg>
                </div>
                <div class="text-lg font-semibold text-charcoal-blue-700 mb-1">Komunitas Beragam</div>
                <div class="text-gray-600 text-sm">Ragam bidang: pendidikan, lingkungan, ekonomi kreatif, dan teknologi.</div>
            </div>
            <div class="relative p-6 rounded-2xl border border-gray-100 shadow-md hover:shadow-2xl hover:-translate-y-1 transition-transform bg-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1" style="background: linear-gradient(90deg, var(--color-tuscan-sun-300), var(--color-verdigris-500));"></div>
                <div class="absolute -top-8 -right-10 w-40 h-40 rounded-full bg-tuscan-sun-100 blur-2xl opacity-30"></div>
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-sm ring-1 ring-tuscan-sun-200/50" style="background: linear-gradient(135deg, var(--color-tuscan-sun-100), var(--color-tuscan-sun-200)); color: var(--color-charcoal-blue-700);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
                </div>
                <div class="text-lg font-semibold text-charcoal-blue-700 mb-1">Kegiatan Positif</div>
                <div class="text-gray-600 text-sm">Agenda rutin dan event bermanfaat untuk warga.</div>
            </div>
            <div class="relative p-6 rounded-2xl border border-gray-100 shadow-md hover:shadow-2xl hover:-translate-y-1 transition-transform bg-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1" style="background: linear-gradient(90deg, var(--color-sandy-brown-300), var(--color-burnt-peach-400));"></div>
                <div class="absolute -top-8 -right-10 w-40 h-40 rounded-full bg-sandy-brown-100 blur-2xl opacity-30"></div>
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-sm ring-1 ring-sandy-brown-200/50" style="background: linear-gradient(135deg, var(--color-sandy-brown-100), var(--color-sandy-brown-200)); color: var(--color-charcoal-blue-700);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/></svg>
                </div>
                <div class="text-lg font-semibold text-charcoal-blue-700 mb-1">Mudah Diakses</div>
                <div class="text-gray-600 text-sm">Antarmuka ramah pengguna untuk semua kalangan.</div>
            </div>
            <div class="relative p-6 rounded-2xl border border-gray-100 shadow-md hover:shadow-2xl hover:-translate-y-1 transition-transform bg-white overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1" style="background: linear-gradient(90deg, var(--color-burnt-peach-300), var(--color-verdigris-500));"></div>
                <div class="absolute -top-8 -right-10 w-40 h-40 rounded-full bg-burnt-peach-100 blur-2xl opacity-30"></div>
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-4 shadow-sm ring-1 ring-burnt-peach-200/50" style="background: linear-gradient(135deg, var(--color-burnt-peach-100), var(--color-burnt-peach-200)); color: var(--color-charcoal-blue-700);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="text-lg font-semibold text-charcoal-blue-700 mb-1">Informasi Terverifikasi</div>
                <div class="text-gray-600 text-sm">Konten dikelola komunitas dan admin kalurahan.</div>
            </div>
        </div>
    </div>
</div>

<div class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-charcoal-blue-500 mb-4">Komunitas Unggulan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Jelajahi berbagai komunitas aktif yang memberikan dampak positif bagi warga Kalurahan Trimulyo.</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">
            @forelse($popularCommunities ?? [] as $community)
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                <div class="h-56 bg-charcoal-blue-100 flex items-center justify-center overflow-hidden relative">
                     @if($community->image)
                        <img src="{{ filter_var($community->image, FILTER_VALIDATE_URL) ? $community->image : asset('storage/' . $community->image) }}" alt="{{ $community->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                     @else
                        <div class="w-full h-full bg-gradient-to-br from-charcoal-blue-400 to-charcoal-blue-600 flex items-center justify-center text-white">
                            <span class="text-5xl font-bold">{{ substr($community->name, 0, 1) }}</span>
                        </div>
                     @endif
                     <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-verdigris-600 shadow-sm">
                        {{ $community->category }}
                     </div>
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-bold mt-2 mb-3 text-charcoal-blue-500 group-hover:text-verdigris-600 transition">
                        {{ $community->name }}
                    </h3>
                    @php
                        $shortDescription = \Illuminate\Support\Str::limit(strip_tags($community->description), 110);
                    @endphp
                    <p class="text-gray-600 mb-6 line-clamp-2 leading-relaxed">
                        {{ $shortDescription }}
                    </p>
                    <div class="pt-2 border-t border-gray-100">
                        <a href="{{ route('communities.show', $community) }}" class="mt-4 inline-flex items-center justify-center border-2 border-verdigris-600 text-verdigris-600 px-6 py-2 rounded-lg text-sm font-bold hover:bg-verdigris-600 hover:text-white transition shadow-sm hover:shadow-md">
                            <span>Lihat Detail</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-500">Belum ada komunitas yang ditampilkan.</p>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-16">
            <a href="{{ route('communities.index') }}" class="inline-flex items-center justify-center border-2 border-verdigris-600 text-verdigris-600 px-8 py-3 rounded-lg font-bold hover:bg-verdigris-600 hover:text-white transition shadow-sm hover:shadow-md">
                Lihat Semua Komunitas
            </a>
        </div>
    </div>
</div>

@if(($upcomingActivities ?? null) && count($upcomingActivities) > 0)
<div class="bg-gradient-to-b from-white to-charcoal-blue-50 py-16">
    <div class="container mx-auto px-6 md:px-8">
        <div class="flex items-baseline justify-between mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-charcoal-blue-600">Kegiatan Mendatang</h2>
            <a href="{{ route('activities.index') }}" class="text-verdigris-700 font-semibold hover:text-verdigris-800">Lihat semua</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($upcomingActivities as $activity)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden">
                <div class="h-40 bg-charcoal-blue-100 relative">
                    @if($activity->image)
                        <img src="{{ filter_var($activity->image, FILTER_VALIDATE_URL) ? $activity->image : asset('storage/' . $activity->image) }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                    @endif
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full text-xs font-bold bg-white/90 backdrop-blur-sm text-charcoal-blue-700 shadow-sm">{{ \Carbon\Carbon::parse($activity->date)->translatedFormat('d M Y') }}</div>
                </div>
                <div class="p-6">
                    <div class="text-sm text-verdigris-700 font-semibold mb-1">{{ $activity->category }}</div>
                    <div class="text-lg font-semibold text-charcoal-blue-700 mb-2">{{ $activity->title }}</div>
                    <div class="text-gray-600 text-sm line-clamp-2 mb-4">{{ $activity->description }}</div>
                    <a href="{{ route('activities.show', $activity) }}" class="inline-flex items-center text-verdigris-700 font-semibold hover:text-verdigris-900 transition">Detail Kegiatan
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- Stats Section -->
<div class="bg-charcoal-blue-900 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center items-stretch">
            <div class="flex flex-col items-center justify-center p-4">
                <div class="text-5xl md:text-6xl font-extrabold leading-none mb-2" style="font-variant-numeric: tabular-nums;">15+</div>
                <div class="text-charcoal-blue-200 text-sm md:text-base">Komunitas Aktif</div>
            </div>
            <div class="flex flex-col items-center justify-center p-4">
                <div class="text-5xl md:text-6xl font-extrabold leading-none mb-2" style="font-variant-numeric: tabular-nums;">500+</div>
                <div class="text-charcoal-blue-200 text-sm md:text-base">Anggota Terdaftar</div>
            </div>
            <div class="flex flex-col items-center justify-center p-4">
                <div class="text-5xl md:text-6xl font-extrabold leading-none mb-2" style="font-variant-numeric: tabular-nums;">30+</div>
                <div class="text-charcoal-blue-200 text-sm md:text-base">Kegiatan Bulanan</div>
            </div>
            <div class="flex flex-col items-center justify-center p-4">
                <div class="text-5xl md:text-6xl font-extrabold leading-none mb-2" style="font-variant-numeric: tabular-nums;">4</div>
                <div class="text-charcoal-blue-200 text-sm md:text-base">Padukuhan</div>
            </div>
        </div>
    </div>

<div id="bergabung" class="bg-white py-16">
    <div class="container mx-auto px-6 md:px-8 text-center">
        <div class="max-w-3xl mx-auto">
            <h3 class="text-3xl md:text-4xl font-bold text-charcoal-blue-600 mb-4">Ayo Bergabung</h3>
            <p class="text-gray-600 mb-8">Jadilah bagian dari gerakan positif di Kalurahan Trimulyo. Buat komunitas baru atau daftar sebagai anggota.</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-3.5 rounded-lg font-bold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition" style="background: linear-gradient(135deg, var(--color-verdigris-500), var(--color-verdigris-700)); color: white;">Daftar Anggota</a>
                <a href="{{ route('communities.index') }}" class="px-8 py-3.5 rounded-lg font-bold text-lg border hover:shadow-md transition" style="border-color: var(--color-verdigris-600); color: var(--color-verdigris-700);">Lihat Komunitas</a>
            </div>
        </div>
    </div>
</div>
</div>
