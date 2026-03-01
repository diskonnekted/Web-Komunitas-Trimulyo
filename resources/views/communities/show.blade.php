@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pb-20">
    <!-- Header Image -->
    <div class="h-80 bg-charcoal-blue-900 relative">
        @if($community->image)
            @if(filter_var($community->image, FILTER_VALIDATE_URL))
                <img src="{{ $community->image }}" alt="{{ $community->name }}" class="w-full h-full object-cover opacity-60">
            @else
                <img src="{{ asset('storage/' . $community->image) }}" alt="{{ $community->name }}" class="w-full h-full object-cover opacity-60">
            @endif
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
                    <div class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-2xl shadow-lg flex items-center justify-center text-verdigris-600 -mt-16 md:-mt-20 border-4 border-white overflow-hidden">
                         @if($community->image)
                             @if(filter_var($community->image, FILTER_VALIDATE_URL))
                                 <img src="{{ $community->image }}" class="w-full h-full object-cover">
                             @else
                                 <img src="{{ asset('storage/' . $community->image) }}" class="w-full h-full object-cover">
                             @endif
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
                    <!-- Left Column -->
                    <div class="lg:col-span-2 space-y-12">
                        <!-- 1. Tentang Kami -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">01</span>
                                Tentang Kami
                            </h2>
                            <div class="prose prose-lg text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-2xl border border-gray-100">
                                {!! strip_tags($community->description, '<p><br><strong><b><em><i><ul><ol><li><h2><h3><h4><blockquote>') !!}
                            </div>
                        </div>

                        <!-- 2. Struktur Organisasi (Ketua & Pengurus) -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">02</span>
                                Struktur Organisasi
                            </h2>
                            
                            <!-- Ketua -->
                            @if($leader)
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-700 mb-4 pl-2 border-l-4 border-verdigris-500">Ketua Komunitas</h3>
                                <div class="flex items-center gap-4 bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                                    <div class="w-16 h-16 bg-charcoal-blue-100 rounded-full flex items-center justify-center text-charcoal-blue-600 font-bold text-2xl overflow-hidden">
                                        @if($leader->avatar)
                                            @if(filter_var($leader->avatar, FILTER_VALIDATE_URL))
                                                <img src="{{ $leader->avatar }}" alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset('storage/' . $leader->avatar) }}" alt="{{ $leader->name }}" class="w-full h-full object-cover">
                                            @endif
                                        @else
                                            {{ substr($leader->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-charcoal-blue-600">{{ $leader->name }}</h4>
                                        <p class="text-verdigris-600 font-medium">{{ $leader->position ?? 'Ketua' }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Pengurus Lainnya -->
                            @if($admins->count() > 0)
                            <div>
                                <h3 class="text-lg font-semibold text-gray-700 mb-4 pl-2 border-l-4 border-verdigris-500">Pengurus</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($admins as $admin)
                                        @if(!$leader || $admin->id !== $leader->id)
                                        <div class="flex items-center gap-3 bg-white p-3 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 font-bold text-lg overflow-hidden">
                                                @if($admin->avatar)
                                                    @if(filter_var($admin->avatar, FILTER_VALIDATE_URL))
                                                        <img src="{{ $admin->avatar }}" alt="{{ $admin->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <img src="{{ asset('storage/' . $admin->avatar) }}" alt="{{ $admin->name }}" class="w-full h-full object-cover">
                                                    @endif
                                                @else
                                                    {{ substr($admin->name, 0, 1) }}
                                                @endif
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800">{{ $admin->name }}</h4>
                                                <p class="text-sm text-gray-500">{{ $admin->position ?? 'Pengurus' }}</p>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- 3. Anggota Komunitas -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">03</span>
                                Anggota Komunitas
                            </h2>
                            @if($members->count() > 0)
                                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
                                    <div class="flex flex-wrap gap-4">
                                        @foreach($members as $member)
                                            <div class="flex flex-col items-center gap-2 w-20">
                                                <div class="w-14 h-14 bg-verdigris-50 rounded-full flex items-center justify-center text-verdigris-600 font-bold text-lg ring-2 ring-white shadow-sm overflow-hidden">
                                                    @if($member->avatar)
                                                        @if(filter_var($member->avatar, FILTER_VALIDATE_URL))
                                                            <img src="{{ $member->avatar }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                                        @else
                                                            <img src="{{ asset('storage/' . $member->avatar) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                                        @endif
                                                    @else
                                                        {{ substr($member->name, 0, 1) }}
                                                    @endif
                                                </div>
                                                <span class="text-xs text-center font-medium text-gray-600 truncate w-full">{{ explode(' ', $member->name)[0] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                                        <span class="text-sm text-gray-500">Total {{ $members->count() }} Anggota Terdaftar</span>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 italic">Belum ada anggota terdaftar.</p>
                            @endif
                        </div>

                        <!-- 4. Galeri Kegiatan -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">04</span>
                                Galeri Kegiatan
                            </h2>
                            @if(isset($activityGalleries) && $activityGalleries->count() > 0)
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                                    @foreach($activityGalleries as $gallery)
                                        @php $activity = $gallery->activity; @endphp
                                        @if($activity)
                                            <a href="{{ route('activities.show', $activity) }}" class="group relative block aspect-square bg-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                                                @if(filter_var($gallery->image, FILTER_VALIDATE_URL))
                                                    <img src="{{ $gallery->image }}" alt="{{ $gallery->caption ?? $activity->title ?? 'Dokumentasi Kegiatan' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                                                @else
                                                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->caption ?? $activity->title ?? 'Dokumentasi Kegiatan' }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                                                @endif
                                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300"></div>
                                                <div class="absolute inset-x-0 bottom-0 p-4">
                                                    <div class="bg-black/50 text-white text-xs font-medium px-2 py-1 rounded-md inline-block">
                                                        {{ $gallery->caption ?? $activity->title ?? 'Dokumentasi Kegiatan' }}
                                                    </div>
                                                </div>
                                            </a>
                                        @else
                                            <div class="group relative aspect-square bg-gray-100 rounded-xl overflow-hidden shadow-sm">
                                                @if(filter_var($gallery->image, FILTER_VALIDATE_URL))
                                                    <img src="{{ $gallery->image }}" alt="{{ $gallery->caption ?? 'Dokumentasi Kegiatan' }}" class="w-full h-full object-cover">
                                                @else
                                                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->caption ?? 'Dokumentasi Kegiatan' }}" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            @php
                                $activityCategoryColors = [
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
                                    'LAINNYA' => 'bg-gray-100 text-gray-800',
                                    'PERTANIAN' => 'bg-lime-100 text-lime-800',
                                ];
                            @endphp

                            @if(isset($communityActivities) && $communityActivities->count() > 0)
                                <div class="mt-4">
                                    <h3 class="text-lg font-semibold text-charcoal-blue-500 mb-4">Kegiatan Komunitas</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        @foreach($communityActivities as $activity)
                                            @include('activities.card', [
                                                'activity' => $activity,
                                                'categoryColors' => $activityCategoryColors
                                            ])
                                        @endforeach
                                    </div>
                                </div>
                            @elseif(!isset($activityGalleries) || $activityGalleries->count() === 0)
                                <p class="text-gray-500 italic">Belum ada galeri atau kegiatan yang tercatat.</p>
                            @endif
                        </div>

                        <!-- 5. Penghargaan -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">05</span>
                                Penghargaan
                            </h2>
                            @if($community->awards->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($community->awards as $award)
                                        <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm flex gap-5 hover:shadow-md transition">
                                            <div class="w-24 h-24 md:w-28 md:h-28 rounded-xl flex items-center justify-center flex-shrink-0 bg-yellow-50 overflow-hidden">
                                                @if($award->image)
                                                    @php
                                                        $awardSrc = filter_var($award->image, FILTER_VALIDATE_URL)
                                                            ? $award->image
                                                            : asset('storage/' . ltrim($award->image, '/'));
                                                    @endphp
                                                    <img src="{{ $awardSrc }}" alt="{{ $award->name }}" class="w-full h-full object-cover">
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow-500" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.699-3.181a1 1 0 011.827.954L17.479 6.944a1 1 0 01-1.64 1.055l-3.839-1.535V17a1 1 0 01-2 0V6.464l-3.839 1.535a1 1 0 01-1.64-1.055l.994-3.165A1 1 0 016.345 2.82l1.699 3.181L12 4.323V3a1 1 0 011-1z" clip-rule="evenodd" />
                                                    </svg>
                                                @endif
                                            </div>
                                            <div>
                           		            <h4 class="font-bold text-gray-800">{{ $award->name }}</h4>
                                                <span class="inline-flex items-center text-xs font-bold bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full mt-1">{{ $award->year }}</span>
                                                @if($award->description)
                                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $award->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 italic">Belum ada penghargaan.</p>
                            @endif
                        </div>

                        <!-- 6. Berita Terkini -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">06</span>
                                Berita Terkini
                            </h2>
                            @if($community->news->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($community->news as $news)
                                        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col h-full">
                                            <div class="h-48 overflow-hidden relative">
                                                @if(filter_var($news->image, FILTER_VALIDATE_URL))
                                                    <img src="{{ $news->image }}" alt="{{ $news->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                                @else
                                                    <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                                @endif
                                                <div class="absolute top-2 right-2 bg-verdigris-500 text-white text-xs font-bold px-2 py-1 rounded-md shadow-sm">
                                                    {{ $news->published_at->translatedFormat('d M Y') }}
                                                </div>
                                            </div>
                                            <div class="p-4 flex flex-col flex-grow">
                                                <h3 class="font-bold text-lg text-charcoal-blue-600 mb-2 line-clamp-2 hover:text-verdigris-500">
                                                    <a href="{{ route('news.show', $news) }}">{{ $news->title }}</a>
                                                </h3>
                                                <p class="text-sm text-gray-500 line-clamp-3 mb-4 flex-grow">{{ $news->excerpt }}</p>
                                                <a href="{{ route('news.show', $news) }}" class="text-verdigris-600 font-bold text-sm hover:underline mt-auto inline-flex items-center">
                                                    Baca Selengkapnya
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 italic">Belum ada berita terkini.</p>
                            @endif
                        </div>

                        <!-- 7. Kelas/Pelajaran Komunitas -->
                        <div>
                            <h2 class="text-2xl font-bold text-charcoal-blue-500 mb-6 flex items-center gap-3">
                                <span class="w-10 h-10 bg-verdigris-100 text-verdigris-600 rounded-xl flex items-center justify-center font-bold">07</span>
                                Kelas & Pelajaran
                            </h2>
                            @if($community->courses->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($community->courses as $course)
                                        <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col h-full group">
                                            <div class="h-48 overflow-hidden relative">
                                                <img src="{{ $course->image }}" alt="{{ $course->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                                                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition duration-300"></div>
                                                <div class="absolute bottom-4 left-4 right-4">
                                                    <span class="inline-block bg-verdigris-500 text-white text-xs font-bold px-2 py-1 rounded mb-2">
                                                        KURSUS
                                                    </span>
                                                    <h3 class="text-white font-bold text-lg leading-tight line-clamp-2">{{ $course->title }}</h3>
                                                </div>
                                            </div>
                                            <div class="p-4 flex flex-col flex-grow">
                                                <p class="text-sm text-gray-500 line-clamp-3 mb-4 flex-grow">{{ $course->description }}</p>
                                                
                                                <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center">
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-bold">
                                                            {{ substr($course->author ?? 'A', 0, 1) }}
                                                        </div>
                                                        <span class="text-xs text-gray-500">{{ $course->author ?? 'Admin' }}</span>
                                                    </div>
                                                    <a href="{{ route('courses.show', $course) }}" class="text-verdigris-600 font-bold text-sm hover:underline flex items-center gap-1">
                                                        Akses Materi
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                        </svg>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 italic">Belum ada kelas/pelajaran yang tersedia.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column (Sidebar) -->
                    <div class="space-y-8">
                        <!-- Agenda Terdekat Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200">
                            <div class="p-6 h-full">
                                <h3 class="text-xl font-bold text-charcoal-blue-600 mb-6 flex items-center gap-2 border-b border-gray-100 pb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-verdigris-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Agenda Terdekat
                                </h3>
                                
                                <div class="space-y-6">
                                    @forelse($upcomingActivities as $activity)
                                        <div class="relative pl-6 border-l-2 border-verdigris-200 group">
                                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-verdigris-500 border-4 border-white group-hover:scale-125 transition"></div>
                                            
                                            <span class="text-xs font-bold text-verdigris-600 uppercase tracking-wider mb-1 block">
                                                {{ \Carbon\Carbon::parse($activity->date)->translatedFormat('d F Y, H:i') }}
                                            </span>
                                            <h4 class="font-bold text-lg text-gray-800 leading-tight mb-1 group-hover:text-verdigris-600 transition">{{ $activity->title }}</h4>
                                            @php
                                                $activityExcerpt = \Illuminate\Support\Str::limit(strip_tags($activity->description), 120);
                                            @endphp
                                            <p class="text-sm text-gray-600 line-clamp-2">{{ $activityExcerpt }}</p>
                                            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ $activity->location }}
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-gray-500 italic text-center py-4">Tidak ada agenda dalam waktu dekat.</p>
                                    @endforelse
                                </div>
                                
                                <div class="mt-8 pt-4 border-t border-gray-100 text-center">
                                    <a href="{{ route('activities.index', ['search' => $community->name]) }}" class="text-sm font-bold text-verdigris-600 hover:text-verdigris-700 transition flex items-center justify-center gap-1">
                                        Lihat Semua Jadwal
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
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
                                        <p class="font-bold text-charcoal-blue-600">{{ optional($community->contactPerson)->name ?? $community->contact }}</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-green-600 flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 font-medium">Telepon/WhatsApp</p>
                                        <p class="text-green-600 font-bold">{{ $community->contact_phone ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Community Rules -->
                        <div class="rounded-2xl shadow border border-verdigris-700 bg-verdigris-600 text-white overflow-hidden">
                            <div class="px-6 py-4 flex items-center gap-3 bg-verdigris-700">
                                <div class="h-10 w-10 rounded-full bg-white/20 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M5 12h14M5 17h14"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-extrabold tracking-wide text-white">Aturan Komunitas</h3>
                            </div>
                            <div class="px-6 py-6">
                            @php
                                $rules = $community->rules ?? [
                                    'Saling menghormati antar anggota.',
                                    'Gunakan bahasa yang sopan di grup/pertandingan.',
                                    'Dilarang spam dan promosi tanpa izin pengurus.',
                                    'Ikuti jadwal kegiatan tepat waktu.',
                                    'Jaga fasilitas bersama dan kebersihan lokasi kegiatan.',
                                ];
                            @endphp
                            <ul class="space-y-3">
                                @foreach($rules as $rule)
                                    <li class="flex items-start gap-4">
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-white text-verdigris-700 border border-verdigris-200 font-semibold text-base leading-none tracking-tight flex-shrink-0 shadow-sm">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="flex-1 px-4 py-3 rounded-lg bg-verdigris-500/20 border border-verdigris-500/40 text-white">
                                            {{ $rule }}
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
