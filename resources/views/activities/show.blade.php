@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-charcoal-blue-50 py-12">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="relative h-64 md:h-96">
                <img src="{{ $activity->featured_image }}" alt="{{ $activity->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                <div class="absolute top-4 left-4">
                    <a href="{{ route('activities.index') }}" class="inline-flex items-center bg-white/80 text-charcoal-blue-800 hover:bg-white px-3 py-1.5 rounded-full text-sm font-semibold shadow-md backdrop-blur-sm transition">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar Kegiatan
                    </a>
                </div>
                <div class="absolute bottom-0 left-0 p-8 text-white">
                    <span class="bg-verdigris-500 text-white px-4 py-1 rounded-full text-sm font-bold mb-3 inline-block">
                        {{ str_replace('_', ' ', $activity->category) }}
                    </span>
                    <h1 class="text-3xl md:text-5xl font-bold mb-2" style="color: var(--color-tuscan-sun-50, #fefae0);">{{ $activity->title }}</h1>
                    <div class="flex items-center space-x-4 text-white/90">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $activity->date->translatedFormat('l, d F Y - H:i') }} WIB
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $activity->location }}
                        </div>
                    </div>
                </div>
                
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-2xl font-bold text-charcoal-blue-600 mb-3">Deskripsi Kegiatan</h2>
                        <div class="prose max-w-none text-charcoal-blue-600 prose-headings:text-charcoal-blue-700 prose-strong:text-charcoal-blue-700">
                            {!! $activity->description !!}
                        </div>
                    </div>

                    @if($activity->output_description)
                        <div class="rounded-2xl shadow-sm border border-tuscan-sun-200 bg-tuscan-sun-50 p-6">
                            <h2 class="text-2xl font-bold text-charcoal-blue-600 mb-3">Output Kegiatan</h2>
                            <div class="prose max-w-none text-charcoal-blue-600">
                                <p class="whitespace-pre-line">{{ $activity->output_description }}</p>
                            </div>
                        </div>
                    @endif

                    @if($activity->participants)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 border-l-4 border-verdigris-400">
                            <h2 class="text-2xl font-bold text-charcoal-blue-600 mb-3">Peserta</h2>
                            @php
                                $participants = preg_split("/\r\n|\n|\r/", trim($activity->participants));
                            @endphp
                            <ul class="space-y-1 text-charcoal-blue-500">
                                @foreach($participants as $p)
                                    @if(trim($p) !== '')
                                        <li class="flex items-start gap-2 text-sm">
                                            <span class="mt-1 inline-block w-1.5 h-1.5 rounded-full bg-verdigris-500"></span>
                                            <span class="whitespace-pre-line">{{ trim($p) }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($activity->committee)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 border-l-4 border-charcoal-blue-400">
                            <h2 class="text-2xl font-bold text-charcoal-blue-600 mb-3">Panitia</h2>
                            @php
                                $committees = preg_split("/\r\n|\n|\r/", trim($activity->committee));
                            @endphp
                            <ul class="space-y-1 text-charcoal-blue-500">
                                @foreach($committees as $c)
                                    @if(trim($c) !== '')
                                        <li class="flex items-start gap-2 text-sm">
                                            <span class="mt-1 inline-block w-1.5 h-1.5 rounded-full bg-charcoal-blue-500"></span>
                                            <span class="whitespace-pre-line">{{ trim($c) }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($activity->galleries->count() > 0)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                            <h2 class="text-2xl font-bold text-charcoal-blue-600 mb-4">Galeri Kegiatan</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($activity->galleries as $gallery)
                                    @php $url = $gallery->url; @endphp
                                    @if($url)
                                        <div class="relative aspect-square rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                                            <img src="{{ $url }}" alt="{{ $gallery->caption ?? 'Dokumentasi Kegiatan' }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="space-y-6">
                    <div class="bg-charcoal-blue-50 p-6 rounded-xl">
                        <h3 class="text-lg font-bold text-charcoal-blue-500 mb-4">Penyelenggara</h3>
                        <div class="flex items-center">
                            <div class="bg-verdigris-100 p-3 rounded-full mr-4">
                                <svg class="w-6 h-6 text-verdigris-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div>
                                @if($activity->community)
                                    <a href="{{ route('communities.show', $activity->community) }}" class="font-bold text-verdigris-600 hover:text-verdigris-700 hover:underline block text-lg">
                                        {{ $activity->community->name }}
                                    </a>
                                    <span class="text-sm text-charcoal-blue-400">Penyelenggara Utama</span>
                                @else
                                    <p class="font-bold text-charcoal-blue-600 text-lg">{{ $activity->organizer ?? 'Pemerintah Kalurahan' }}</p>
                                    <span class="text-sm text-charcoal-blue-400">Penyelenggara</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-gray-100">
                        <h3 class="text-lg font-bold text-charcoal-blue-600 mb-4">Pendaftaran Peserta</h3>
                        @if (session('success'))
                            <div class="mb-3 text-sm p-3 rounded-md bg-verdigris-50 text-verdigris-700 border border-verdigris-200">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="mb-3 text-sm p-3 rounded-md bg-red-50 text-red-700 border border-red-200">
                                {{ session('error') }}
                            </div>
                        @endif
                        @auth
                            <form action="{{ route('activities.register', $activity) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-verdigris-600 text-white hover:bg-verdigris-700 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M8 9a3 3 0 106 0 3 3 0 00-6 0z" /><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.523 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7S1.732 14.057.458 10z" clip-rule="evenodd" /></svg>
                                    Daftar Kegiatan
                                </button>
                            </form>
                            <p class="text-xs text-gray-500">Anda login sebagai anggota. Klik tombol untuk mendaftar.</p>
                        @endauth
                        @guest
                            <a href="{{ route('login') }}?redirect_to={{ urlencode(request()->fullUrl()) }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-verdigris-50 text-verdigris-700 border border-verdigris-200 hover:bg-verdigris-100 transition">
                                Masuk untuk mendaftar
                            </a>
                            <p class="text-xs text-gray-500 mt-2">
                                Belum punya akun? <a class="text-verdigris-700 hover:underline" href="{{ route('register') }}">Daftar sebagai anggota komunitas</a>.
                            </p>
                        @endguest
                    </div>

                    @if($activity->speaker_name || $activity->speaker_institution || $activity->speaker_expertise)
                    <div class="bg-white p-6 rounded-xl border border-gray-100">
                        <h3 class="text-lg font-bold text-charcoal-blue-600 mb-4">Narasumber</h3>
                        <div class="grid grid-cols-1 gap-2 text-charcoal-blue-700">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-charcoal-blue-400 font-semibold">Nama</p>
                                <p class="font-bold">{{ $activity->speaker_name ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wide text-charcoal-blue-400 font-semibold">Institusi</p>
                                <p class="font-bold">{{ $activity->speaker_institution ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wide text-charcoal-blue-400 font-semibold">Kompetensi</p>
                                <p class="font-bold">{{ $activity->speaker_expertise ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($activity->participant_rules || $activity->required_equipment)
                    <div class="rounded-2xl border border-gray-100 overflow-hidden shadow-sm bg-white">
                        <div class="px-6 py-4 bg-gradient-to-r from-verdigris-600 to-verdigris-500 text-white">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 12l2 2 4-4M12 22a10 10 0 100-20 10 10 0 000 20z"/></svg>
                                <h3 class="text-lg font-bold">Aturan untuk Peserta</h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-4 text-charcoal-blue-700">
                            @if($activity->participant_rules)
                                @php $rules = preg_split("/\r\n|\n|\r/", trim($activity->participant_rules)); @endphp
                                <ul class="space-y-2">
                                    @foreach($rules as $rule)
                                        @if(trim($rule) !== '')
                                            <li class="flex items-start gap-3">
                                                <span class="mt-0.5 inline-flex h-5 w-5 rounded-full bg-verdigris-100 text-verdigris-700 items-center justify-center">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"/></svg>
                                                </span>
                                                <span class="text-sm">{{ trim($rule) }}</span>
                                            </li>
                                        @endif
                                    @endforeach
                                </ul>
                            @endif
                            @if($activity->required_equipment)
                                @php $equip = preg_split("/\r\n|\n|\r/", trim($activity->required_equipment)); @endphp
                                <div class="pt-4 border-t border-gray-100">
                                    <h4 class="text-sm font-semibold text-charcoal-blue-600 mb-2">Peralatan yang Harus Dibawa</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($equip as $item)
                                            @if(trim($item) !== '')
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-charcoal-blue-50 text-charcoal-blue-700 text-xs border border-charcoal-blue-100">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M17.898 6.382l-4.28-4.28a1 1 0 00-1.415 0l-1.22 1.22a1 1 0 000 1.414l.707.707-7.07 7.07a2 2 0 00-.586 1.414V16a2 2 0 002 2h2.073a2 2 0 001.414-.586l7.07-7.07.707.707a1 1 0 001.415 0l1.22-1.22a1 1 0 000-1.415z"/></svg>
                                                    <span>{{ trim($item) }}</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <div class="bg-charcoal-blue-50 p-6 rounded-xl">
                        <h3 class="text-lg font-bold text-charcoal-blue-500 mb-4">Bagikan</h3>
                        <div class="flex space-x-4">
                            <!-- Social Share Buttons -->
                            <button class="bg-[#1877F2] text-white p-2 rounded-full hover:opacity-90 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </button>
                            <button class="bg-[#1DA1F2] text-white p-2 rounded-full hover:opacity-90 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                            </button>
                            <button class="bg-[#25D366] text-white p-2 rounded-full hover:opacity-90 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
