@extends('layouts.app')

@section('content')
@php
$categoryColors = [
    'UMKM' => 'bg-blue-100 text-blue-800',
    'OLAHRAGA' => 'bg-green-100 text-green-800',
    'SENI' => 'bg-purple-100 text-purple-800',
    'LINGKUNGAN' => 'bg-emerald-100 text-emerald-800',
    'INTERNET_MARKETING' => 'bg-indigo-100 text-indigo-800',
    'TTG' => 'bg-orange-100 text-orange-800',
    'RELIGI' => 'bg-yellow-100 text-yellow-800',
    'PEMUDA' => 'bg-red-100 text-red-800',
    'WANITA' => 'bg-pink-100 text-pink-800',
    'PENDIDIKAN' => 'bg-cyan-100 text-cyan-800',
    'KESEHATAN' => 'bg-teal-100 text-teal-800',
    'LAINNYA' => 'bg-gray-100 text-gray-800'
];
@endphp

<div class="min-h-screen bg-charcoal-blue-50 py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-charcoal-blue-500 mb-4">Kegiatan Komunitas</h1>
            <p class="text-lg text-charcoal-blue-400 max-w-2xl mx-auto">
                Jadwal lengkap kegiatan dan event dari berbagai komunitas di Kalurahan Trimulyo.
            </p>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <form action="{{ route('activities.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kegiatan..." 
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

        <!-- Tabs -->
        <div class="mb-8 border-b border-charcoal-blue-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button onclick="switchTab('upcoming')" id="tab-upcoming" 
                    class="border-b-2 border-verdigris-500 py-4 px-1 text-sm font-medium text-verdigris-600 hover:text-verdigris-800 transition">
                    Akan Datang ({{ $upcoming->total() }})
                </button>
                <button onclick="switchTab('completed')" id="tab-completed" 
                    class="border-b-2 border-transparent py-4 px-1 text-sm font-medium text-charcoal-blue-400 hover:text-charcoal-blue-500 hover:border-charcoal-blue-300 transition">
                    Selesai ({{ $completed->total() }})
                </button>
            </nav>
        </div>

        <!-- Content -->
        <div id="content-upcoming" class="animate-fade-in">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($upcoming as $activity)
                    @include('activities.card', ['activity' => $activity, 'categoryColors' => $categoryColors])
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-charcoal-blue-400 text-lg">Tidak ada kegiatan yang akan datang.</p>
                    </div>
                @endforelse
            </div>
            
            <!-- Pagination for Upcoming -->
            <div class="mt-4">
                {{ $upcoming->appends(['completed_page' => request('completed_page')])->links() }}
            </div>
        </div>

        <div id="content-completed" class="hidden animate-fade-in">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($completed as $activity)
                    @include('activities.card', ['activity' => $activity, 'categoryColors' => $categoryColors])
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-charcoal-blue-400 text-lg">Tidak ada kegiatan yang telah selesai.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination for Completed -->
            <div class="mt-4">
                {{ $completed->appends(['upcoming_page' => request('upcoming_page')])->links() }}
            </div>
        </div>

    </div>
</div>

<script>
    function switchTab(tabName) {
        const upcomingContent = document.getElementById('content-upcoming');
        const completedContent = document.getElementById('content-completed');
        const upcomingTab = document.getElementById('tab-upcoming');
        const completedTab = document.getElementById('tab-completed');

        if (tabName === 'upcoming') {
            upcomingContent.classList.remove('hidden');
            completedContent.classList.add('hidden');
            
            upcomingTab.classList.add('border-verdigris-500', 'text-verdigris-600');
            upcomingTab.classList.remove('border-transparent', 'text-charcoal-blue-400');
            
            completedTab.classList.add('border-transparent', 'text-charcoal-blue-400');
            completedTab.classList.remove('border-verdigris-500', 'text-verdigris-600');
        } else {
            upcomingContent.classList.add('hidden');
            completedContent.classList.remove('hidden');
            
            completedTab.classList.add('border-verdigris-500', 'text-verdigris-600');
            completedTab.classList.remove('border-transparent', 'text-charcoal-blue-400');
            
            upcomingTab.classList.add('border-transparent', 'text-charcoal-blue-400');
            upcomingTab.classList.remove('border-verdigris-500', 'text-verdigris-600');
        }
    }
</script>
@endsection
