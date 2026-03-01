@extends('layouts.app')

@section('content')
<div class="bg-charcoal-blue-50 py-16 min-h-screen">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-5xl font-bold text-charcoal-blue-500 mb-4">Direktori Komunitas</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Temukan komunitas yang sesuai dengan minat dan bakat Anda di Kalurahan Trimulyo. Mari berkarya bersama!</p>
        </div>
        
        <!-- Search/Filter -->
        <form action="{{ route('communities.index') }}" method="GET" class="bg-white p-4 rounded-xl shadow-sm mb-10 max-w-4xl mx-auto flex flex-col md:flex-row gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama komunitas..." class="flex-grow border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-verdigris-500">
            <select name="category" class="border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-verdigris-500 text-gray-600 bg-white">
                <option value="">Semua Kategori</option>
                <option value="Olahraga" {{ request('category') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                <option value="Seni" {{ request('category') == 'Seni' ? 'selected' : '' }}>Seni & Budaya</option>
                <option value="UMKM" {{ request('category') == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                <option value="Lingkungan" {{ request('category') == 'Lingkungan' ? 'selected' : '' }}>Lingkungan</option>
                <option value="PERTANIAN" {{ request('category') == 'PERTANIAN' ? 'selected' : '' }}>Pertanian</option>
                <option value="DIGITAL" {{ request('category') == 'DIGITAL' ? 'selected' : '' }}>Digital</option>
                <option value="PEMUDA" {{ request('category') == 'PEMUDA' ? 'selected' : '' }}>Pemuda</option>
                <option value="RELIGI" {{ request('category') == 'RELIGI' ? 'selected' : '' }}>Religi</option>
            </select>
            <button type="submit" class="bg-verdigris-500 text-white px-8 py-3 rounded-lg font-bold hover:bg-verdigris-600 transition">Cari</button>
        </form>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($communities as $community)
            <div class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full">
                <div class="h-48 bg-gray-100 flex items-center justify-center relative overflow-hidden group">
                    @if($community->image)
                        @if(filter_var($community->image, FILTER_VALIDATE_URL))
                            <img src="{{ $community->image }}" alt="{{ $community->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <img src="{{ asset('storage/' . $community->image) }}" alt="{{ $community->name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @endif
                    @else
                        <div class="w-full h-full bg-gradient-to-tr from-charcoal-blue-100 to-charcoal-blue-200 flex items-center justify-center">
                            <span class="text-charcoal-blue-300 text-4xl font-bold">{{ substr($community->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                         <span class="bg-white/90 backdrop-blur-sm text-verdigris-700 text-xs font-bold px-3 py-1 rounded-full shadow-sm">{{ $community->category }}</span>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-xl font-bold text-charcoal-blue-500 mb-3">{{ $community->name }}</h3>
                    <p class="text-gray-600 mb-6 line-clamp-3 text-sm leading-relaxed flex-grow">{{ Str::limit(strip_tags($community->description), 180) }}</p>
                    <div class="mt-auto">
                        <a href="{{ route('communities.show', $community) }}" class="block w-full text-center bg-verdigris-50 text-verdigris-700 font-bold py-3 rounded-lg hover:bg-verdigris-500 hover:text-white transition duration-300">Lihat Profil Lengkap</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-20">
                <div class="bg-white rounded-2xl shadow-sm p-12 max-w-lg mx-auto">
                    <div class="text-gray-300 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum ada komunitas</h3>
                    <p class="text-gray-500">Saat ini belum ada data komunitas yang tersedia.</p>
                </div>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $communities->links() }}
        </div>
    </div>
</div>
@endsection
