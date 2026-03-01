@extends('layouts.app')

@section('content')
@php
$categoryColors = [
    'PENGUMUMAN' => 'bg-blue-100 text-blue-800',
    'KEGIATAN' => 'bg-green-100 text-green-800',
    'PRESTASI' => 'bg-yellow-100 text-yellow-800',
    'PEMBANGUNAN' => 'bg-orange-100 text-orange-800',
    'PERTANIAN' => 'bg-emerald-100 text-emerald-800',
    'LINGKUNGAN' => 'bg-teal-100 text-teal-800',
    'PROGRAM' => 'bg-purple-100 text-purple-800',
];
@endphp

<div class="min-h-screen bg-charcoal-blue-50 py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-charcoal-blue-500 mb-4">Berita & Informasi</h1>
            <p class="text-lg text-charcoal-blue-400 max-w-2xl mx-auto">
                Kabar terbaru seputar kegiatan, pembangunan, dan informasi penting dari Kalurahan Trimulyo.
            </p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <form action="{{ route('news.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari berita..." 
                        class="w-full pl-10 pr-4 py-2 border border-charcoal-blue-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-verdigris-500 text-charcoal-blue-600">
                    <svg class="w-5 h-5 text-charcoal-blue-300 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                
                <div class="relative">
                    <select name="category" onchange="this.form.submit()" 
                        class="w-full pl-4 pr-12 py-2 border border-charcoal-blue-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-verdigris-500 text-charcoal-blue-600 bg-white appearance-none">
                        @foreach($categories as $cat)
                            <option value="{{ $cat['value'] }}" {{ $category == $cat['value'] ? 'selected' : '' }}>
                                {{ $cat['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-charcoal-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>

                <div>
                    <button type="submit" class="w-full bg-verdigris-500 text-white px-6 py-2 rounded-lg font-bold hover:bg-verdigris-600 transition shadow-sm">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in">
            @forelse($news as $item)
                @include('news.card', ['news' => $item, 'categoryColors' => $categoryColors])
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-charcoal-blue-400 text-lg">Tidak ada berita yang ditemukan.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $news->links() }}
        </div>

    </div>
</div>
@endsection
