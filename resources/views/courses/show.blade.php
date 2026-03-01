@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-verdigris-50 via-white to-tuscan-sun-50 py-10">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="relative rounded-2xl overflow-hidden shadow-lg mb-8 h-56 md:h-72">
                <img src="{{ $course->image ?: url('trimulyo.webp') }}" alt="{{ $course->title }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-charcoal-blue-900/60 via-charcoal-blue-800/40 to-transparent z-10"></div>
                <div class="absolute inset-0 flex items-end z-20">
                    <div class="p-6 md:p-8">
                        <div class="inline-block bg-charcoal-blue-900/60 backdrop-blur px-4 py-2 rounded-lg">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white">{{ $course->title }}</h1>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-3 text-white/90">
                            @if($course->community)
                            <span class="inline-flex items-center gap-2 bg-white/25 backdrop-blur px-3 py-1 rounded-full">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                {{ $course->community->name }}
                            </span>
                            @endif
                            @if($course->author)
                            <span class="inline-flex items-center gap-2 bg-white/25 backdrop-blur px-3 py-1 rounded-full">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41L18.37 3.29c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                                {{ $course->author }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile fallback sidebar -->
            <div class="md:hidden mb-6">
                <details class="bg-white/90 backdrop-blur rounded-xl shadow border border-charcoal-blue-100">
                    <summary class="cursor-pointer px-5 py-4 flex items-center justify-between">
                        <span class="font-semibold text-charcoal-blue-700">Daftar Materi</span>
                        <svg class="w-5 h-5 text-charcoal-blue-400" viewBox="0 0 24 24" fill="currentColor"><path d="M7 10l5 5 5-5z"/></svg>
                    </summary>
                    <div class="px-3 pb-4">
                        <ul class="space-y-1">
                            @foreach($course->lessons as $lesson)
                            <li>
                                <a href="{{ route('courses.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}"
                                   class="block px-4 py-2 rounded-lg hover:bg-verdigris-50 text-charcoal-blue-600">
                                    {{ $lesson->title }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </details>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <aside class="md:col-span-4">
                    <div class="md:sticky md:top-28 md:h-[calc(100vh-7rem)] md:overflow-y-auto space-y-4 pr-1">
                        <div class="bg-white/80 backdrop-blur rounded-2xl shadow border border-charcoal-blue-100">
                            <div class="p-5 border-b border-charcoal-blue-100">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-lg font-bold text-charcoal-blue-700">Daftar Materi</h2>
                                    <span class="text-xs px-2 py-1 rounded-full bg-verdigris-100 text-verdigris-700">{{ $course->lessons->count() }} materi</span>
                                </div>
                                <p class="text-sm text-charcoal-blue-400">Basic • Medium • Advanced</p>
                            </div>
                            <div class="divide-y divide-gray-100">
                                @php
                                    $grouped = $course->sections->groupBy('level');
                                    $levels = ['BASIC'=>'Basic','MEDIUM'=>'Medium','ADVANCED'=>'Advanced'];
                                    $hasSections = $course->sections->count() > 0;
                                @endphp
                                @if($hasSections)
                                    @foreach($levels as $lvlKey => $lvlLabel)
                                    <div>
                                        <div class="px-5 py-3 bg-gradient-to-r from-verdigris-50 to-transparent text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">{{ $lvlLabel }}</div>
                                        <ul class="p-2">
                                            @foreach(($grouped[$lvlKey] ?? collect()) as $section)
                                                <li class="px-3 pt-2 text-[11px] font-semibold text-charcoal-blue-400">{{ $section->title }}</li>
                                                @foreach($section->lessons as $lesson)
                                                <li>
                                                    <a href="{{ route('courses.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}"
                                                       class="group flex items-center justify-between px-4 py-2 rounded-lg transition {{ isset($currentLesson) && $currentLesson->id === $lesson->id ? 'bg-verdigris-600 text-white shadow-sm' : 'hover:bg-verdigris-50 text-charcoal-blue-600' }}">
                                                        <span class="truncate flex items-center gap-2">
                                                            <span class="w-2 h-2 rounded-full {{ isset($currentLesson) && $currentLesson->id === $lesson->id ? 'bg-white' : 'bg-verdigris-400 group-hover:bg-verdigris-600' }}"></span>
                                                            {{ $lesson->title }}
                                                        </span>
                                                        @if(isset($currentLesson) && $currentLesson->id === $lesson->id)
                                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2l-3.5-3.5L4 14.2l5 5 12-12-1.4-1.4z"/></svg>
                                                        @endif
                                                    </a>
                                                </li>
                                                @endforeach
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endforeach
                                @else
                                    <div>
                                        <div class="px-5 py-3 bg-gradient-to-r from-verdigris-50 to-transparent text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">Materi</div>
                                        <ul class="p-2">
                                            @foreach($course->lessons as $lesson)
                                            <li>
                                                <a href="{{ route('courses.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}"
                                                   class="group flex items-center justify-between px-4 py-2 rounded-lg transition {{ isset($currentLesson) && $currentLesson->id === $lesson->id ? 'bg-verdigris-600 text-white shadow-sm' : 'hover:bg-verdigris-50 text-charcoal-blue-600' }}">
                                                    <span class="truncate flex items-center gap-2">
                                                        <span class="w-2 h-2 rounded-full {{ isset($currentLesson) && $currentLesson->id === $lesson->id ? 'bg-white' : 'bg-verdigris-400 group-hover:bg-verdigris-600' }}"></span>
                                                        {{ $lesson->title }}
                                                    </span>
                                                </a>
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </aside>

                <main class="md:col-span-8 space-y-6">
                    @if(isset($currentLesson) && $currentLesson->video_url)
                    <div class="bg-white/80 backdrop-blur rounded-2xl shadow border border-charcoal-blue-100 overflow-hidden w-full">
                        <div class="relative w-full overflow-hidden" style="padding-bottom:56.25%">
                            <iframe class="absolute top-0 left-0 w-full h-full" src="{{ $currentLesson->video_url }}" frameborder="0" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                    @endif

                    <div class="bg-white/80 backdrop-blur rounded-2xl shadow border border-charcoal-blue-100 p-6 md:p-8 w-full">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                            <h2 class="text-2xl font-extrabold text-charcoal-blue-700">{{ isset($currentLesson) ? $currentLesson->title : 'Deskripsi Kursus' }}</h2>
                            <div class="flex items-center gap-2">
                                @if(isset($currentLesson) && $currentLesson->github_url)
                                <a href="{{ $currentLesson->github_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-charcoal-blue-100 hover:bg-verdigris-50 text-charcoal-blue-600">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.73.5.9 5.34.9 11.61c0 4.88 3.16 9.02 7.55 10.48.55.1.75-.24.75-.53 0-.26-.01-1-.02-1.96-3.07.67-3.72-1.48-3.72-1.48-.5-1.27-1.23-1.6-1.23-1.6-1-.68.08-.67.08-.67 1.1.08 1.68 1.13 1.68 1.13.98 1.67 2.57 1.19 3.2.91.1-.71.38-1.19.69-1.47-2.45-.28-5.02-1.22-5.02-5.42 0-1.2.43-2.19 1.14-2.96-.11-.28-.5-1.41.11-2.94 0 0 .94-.3 3.08 1.13.89-.25 1.84-.37 2.79-.38.95.01 1.9.13 2.79.38 2.14-1.44 3.08-1.13 3.08-1.13.61 1.53.22 2.66.11 2.94.71.77 1.14 1.76 1.14 2.96 0 4.21-2.58 5.14-5.03 5.41.39.33.73.98.73 1.99 0 1.44-.01 2.6-.01 2.95.0.29.2.64.76.53 4.38-1.46 7.54-5.6 7.54-10.48C23.1 5.34 18.27.5 12 .5z"/></svg>
                                    GitHub
                                </a>
                                @endif
                                @if(isset($currentLesson) && $currentLesson->download_url)
                                <a href="{{ $currentLesson->download_url }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M5 20h14v-2H5v2zm7-18l-5.5 6h4v6h3V8h4L12 2z"/></svg>
                                    Unduh
                                </a>
                                @endif
                            </div>
                        </div>
                        <div class="prose max-w-none text-charcoal-blue-600 w-full">
                            @if($isMember)
                                @if(isset($currentLesson) && $currentLesson->content)
                                    {!! $currentLesson->content !!}
                                @else
                                    {!! $course->content !!}
                                @endif
                            @else
                                <p class="mb-4">{{ \Illuminate\Support\Str::limit(strip_tags(isset($currentLesson) ? $currentLesson->content : ($course->content ?? $course->description)), 260) }}</p>
                                <div class="p-4 rounded-xl bg-verdigris-50 text-verdigris-700 border border-verdigris-100">
                                    Konten lengkap hanya untuk anggota komunitas terkait.
                                </div>
                            @endif
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</div>
@endsection
