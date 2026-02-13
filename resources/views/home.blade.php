@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-charcoal-blue-700 text-white py-32 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-charcoal-blue-600 to-charcoal-blue-900 opacity-90"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay opacity-20"></div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <span class="inline-block py-1 px-3 rounded-full bg-verdigris-500/30 border border-verdigris-400/30 text-verdigris-100 text-sm font-semibold mb-6 backdrop-blur-sm">Selamat Datang di Portal Digital</span>
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">Wadah Komunitas Digital<br/>Kalurahan Trimulyo</h1>
        <p class="text-xl md:text-2xl mb-10 text-charcoal-blue-100 max-w-3xl mx-auto font-light">Temukan, bergabung, dan berkolaborasi dengan berbagai komunitas positif di lingkungan kita untuk kemajuan bersama.</p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('communities.index') }}" class="bg-white text-charcoal-blue-700 px-8 py-3.5 rounded-full font-bold text-lg hover:bg-charcoal-blue-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">Jelajahi Komunitas</a>
            <a href="#" class="bg-transparent border-2 border-white text-white px-8 py-3.5 rounded-full font-bold text-lg hover:bg-white/10 transition">Gabung Sekarang</a>
        </div>
    </div>
</div>

<!-- Featured Communities -->
<div class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-charcoal-blue-500 mb-4">Komunitas Unggulan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Jelajahi berbagai komunitas aktif yang memberikan dampak positif bagi warga Kalurahan Trimulyo.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($featuredCommunities as $community)
            <div class="group bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-2xl transition duration-300 transform hover:-translate-y-1">
                <div class="h-56 bg-charcoal-blue-100 flex items-center justify-center overflow-hidden relative">
                     @if($community->image)
                        <img src="{{ $community->image }}" alt="{{ $community->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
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
                    <h3 class="text-2xl font-bold mt-2 mb-3 text-charcoal-blue-500 group-hover:text-verdigris-600 transition">{{ $community->name }}</h3>
                    <p class="text-gray-600 mb-6 line-clamp-2 leading-relaxed">{{ $community->description }}</p>
                    <a href="{{ route('communities.show', $community) }}" class="inline-flex items-center text-verdigris-600 font-bold hover:text-verdigris-800 transition group-hover:gap-2">
                        Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-500">Belum ada komunitas yang ditampilkan.</p>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-16">
            <a href="{{ route('communities.index') }}" class="inline-flex items-center justify-center border-2 border-verdigris-600 text-verdigris-600 px-8 py-3 rounded-full font-bold hover:bg-verdigris-600 hover:text-white transition shadow-sm hover:shadow-md">
                Lihat Semua Komunitas
            </a>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-charcoal-blue-900 text-white py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">15+</div>
                <div class="text-charcoal-blue-200">Komunitas Aktif</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">500+</div>
                <div class="text-charcoal-blue-200">Anggota Terdaftar</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">30+</div>
                <div class="text-charcoal-blue-200">Kegiatan Bulanan</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">4</div>
                <div class="text-charcoal-blue-200">Padukuhan</div>
            </div>
        </div>
    </div>
</div>
@endsection
