@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pb-20">
    <!-- Header Image -->
    <div class="h-80 bg-charcoal-blue-900 relative">
        @if($community->image)
            <img src="{{ $community->image }}" alt="{{ $community->name }}" class="w-full h-full object-cover opacity-60">
        @else
             <div class="w-full h-full bg-gradient-to-r from-charcoal-blue-800 to-charcoal-blue-600 opacity-90 pattern-grid-lg"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-gray-50 via-transparent to-transparent"></div>
    </div>

    <div class="container mx-auto px-4 -mt-32 relative z-10">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <div class="p-8 md:p-12">
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <!-- Icon/Logo -->
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-2xl shadow-lg flex items-center justify-center text-verdigris-600 -mt-16 md:-mt-20 border-4 border-white">
                         @if($community->image)
                             <img src="{{ $community->image }}" class="w-full h-full object-cover rounded-xl">
                         @else
                            <span class="text-5xl font-bold">{{ substr($community->name, 0, 1) }}</span>
                         @endif
                    </div>
                    
                    <div class="flex-grow">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <h1 class="text-3xl md:text-5xl font-bold text-charcoal-blue-500">{{ $community->name }}</h1>
                            <span class="bg-verdigris-100 text-verdigris-700 font-bold px-4 py-1.5 rounded-full text-sm">{{ $community->category }}</span>
                        </div>
                        <p class="text-gray-500 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Kalurahan Trimulyo, Sleman
                        </p>
                    </div>

                    <div class="flex gap-3 w-full md:w-auto">
                        <button class="flex-1 md:flex-none bg-verdigris-500 text-white px-6 py-3 rounded-xl font-bold hover:bg-verdigris-600 transition shadow-lg shadow-verdigris-200">
                            Gabung Komunitas
                        </button>
                    </div>
                </div>

                <div class="mt-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-2 space-y-8">
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 bg-verdigris-100 text-verdigris-600 rounded-lg flex items-center justify-center text-sm">01</span>
                                Tentang Kami
                            </h2>
                            <div class="prose prose-lg text-gray-600 leading-relaxed">
                                {!! nl2br(e($community->description)) !!}
                            </div>
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-4 flex items-center gap-2">
                                <span class="w-8 h-8 bg-verdigris-100 text-verdigris-600 rounded-lg flex items-center justify-center text-sm">02</span>
                                Galeri Kegiatan
                            </h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <!-- Placeholder Gallery -->
                                <div class="aspect-square bg-gray-100 rounded-xl"></div>
                                <div class="aspect-square bg-gray-100 rounded-xl"></div>
                                <div class="aspect-square bg-gray-100 rounded-xl"></div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <h3 class="text-lg font-bold text-charcoal-blue-500 mb-4">Informasi Kontak</h3>
                            <div class="space-y-4">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-verdigris-600 flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">Narahubung</p>
                                        <p class="font-bold text-charcoal-blue-600">{{ $community->contact }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-green-600 flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">WhatsApp</p>
                                        <a href="#" class="text-green-600 font-bold hover:underline">Chat Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-blue-600 text-white p-6 rounded-2xl shadow-lg">
                            <h3 class="text-lg font-bold mb-2">Jadwal Kegiatan</h3>
                            <p class="text-blue-100 text-sm mb-4">Agenda terdekat komunitas ini</p>
                            <div class="bg-white/10 rounded-lg p-3 backdrop-blur-sm">
                                <p class="text-sm font-semibold">Belum ada agenda terdekat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
