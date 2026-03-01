@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-charcoal-blue-50/60 py-8">
    <div class="container mx-auto px-4">
        <style>
            .lms-main, .lms-card, .lms-card * {
                max-width: 100% !important;
            }
            .lesson-content {
                width: 100% !important;
                max-width: 100% !important;
            }
            /* Fallback layout agar tidak tergantung utilitas yang belum ter-compile */
            @media (min-width: 768px) {
                .lms-layout {
                    display: flex;
                    align-items: flex-start;
                    gap: 2rem; /* ~gap-8 */
                }
                .lms-sidebar {
                    width: 22rem !important;
                    flex: none;
                }
                .lms-content {
                    flex: 1;
                    min-width: 0;
                }
            }
            .lesson-title {
                white-space: normal !important;
                word-break: break-word !important;
                overflow: visible !important;
            }
            .lesson-body {
                max-width: 60rem;
                margin: 0 auto;
                display: grid;
                gap: 1.25rem;
            }
            .lesson-body h2 {
                font-size: 1.35rem;
                font-weight: 800;
                color: #12302c;
                margin-top: 0.75rem;
                margin-bottom: 0.5rem;
            }
            .lesson-body h3 {
                font-size: 1.05rem;
                font-weight: 700;
                color: #1f3a36;
                margin-top: 0.75rem;
                margin-bottom: 0.35rem;
            }
            .lesson-body p {
                margin: 0;
                line-height: 1.7;
                color: #122c26;
            }
            .lesson-body ul {
                padding-left: 1.2rem;
                margin: 0.25rem 0 0.75rem 0;
            }
            .lesson-body li {
                margin-bottom: 0.25rem;
            }
            .lesson-body pre {
                background: #0f172a;
                color: #e5e7eb;
                padding: 0.75rem 1rem;
                border-radius: 0.75rem;
                overflow-x: auto;
                font-size: 0.85rem;
            }
            .lesson-body code {
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            }
        </style>
        <div class="relative rounded-2xl overflow-hidden shadow-lg mb-6 h-56 md:h-80">
            <img src="{{ $course->image ?: url('trimulyo.webp') }}" alt="{{ $course->title }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal-blue-900/60 via-charcoal-blue-800/40 to-transparent"></div>
            <div class="absolute left-0 bottom-0 p-6 md:p-8">
                <div class="flex items-center justify-between gap-4">
                    <h1 class="text-3xl md:text-5xl font-extrabold text-white drop-shadow">{{ $course->title }}</h1>
                    @if(auth()->check() && (auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin' || auth()->user()->community_id === $course->community_id))
                    <a href="{{ route('admin.courses.manage', $course->slug) }}" class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/90 text-charcoal-blue-800 hover:bg-white shadow">
                        Kelola Kursus
                    </a>
                    @endif
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-3 text-white/90">
                    @if($course->community)
                    <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur px-3 py-1 rounded-full">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4S14.21 4 12 4 8 5.79 8 8s1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        {{ $course->community->name }}
                    </span>
                    @endif
                    @if($course->author)
                    <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur px-3 py-1 rounded-full">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41L18.37 3.29c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
                        {{ $course->author }}
                    </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Baris bawah: sidebar kiri tetap, konten kanan fleksibel -->
        <div class="md:flex md:items-start md:gap-8 lms-layout">
            <aside class="md:w-80 md:flex-none lms-sidebar">
                <div class="md:sticky md:top-28 md:h-[calc(100vh-7rem)] md:overflow-y-auto pr-1">
                    <div class="bg-white rounded-2xl shadow border border-gray-100">
                        <div class="p-5 border-b border-gray-100">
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
                                    <div class="px-5 py-3 bg-gray-50 text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">{{ $lvlLabel }}</div>
                                    <ul class="p-2">
                                        @foreach(($grouped[$lvlKey] ?? collect()) as $section)
                                            <li class="px-3 pt-2 text-[11px] font-semibold text-charcoal-blue-400">{{ $section->title }}</li>
                                            @foreach($section->lessons as $lesson)
                                            <li>
                                                <a href="{{ route('courses.lms.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}"
                                                   class="group flex items-center justify-between px-4 py-2 rounded-lg transition {{ isset($currentLesson) && $currentLesson->id === $lesson->id ? 'bg-verdigris-600 text-white shadow-sm' : 'hover:bg-verdigris-50 text-charcoal-blue-700' }}">
                                                    <span class="lesson-title flex items-center gap-2">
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
                                    <div class="px-5 py-3 bg-gray-50 text-xs font-semibold text-charcoal-blue-400 uppercase tracking-wider">Materi</div>
                                    <ul class="p-2">
                                        @foreach($course->lessons as $lesson)
                                        <li>
                                            <a href="{{ route('courses.lms.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}"
                                               class="group flex items-center justify-between px-4 py-2 rounded-lg transition hover:bg-verdigris-50 text-charcoal-blue-700">
                                                <span class="lesson-title flex items-center gap-2">
                                                    <span class="w-2 h-2 rounded-full bg-verdigris-400 group-hover:bg-verdigris-600"></span>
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

            <main class="space-y-6 min-w-0 flex-1 w-full max-w-none lms-main lms-content">
                @if(isset($currentLesson) && $currentLesson->video_url)
                <div class="bg-white rounded-2xl shadow border border-gray-100 overflow-hidden w-full max-w-none lms-card">
                    <div class="w-full max-w-none" style="aspect-ratio:16/9;">
                        <iframe class="w-full h-full" src="{{ $currentLesson->video_url }}" frameborder="0" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                @endif

                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6 md:p-8 w-full max-w-none lms-card">
                    @php
                        $section = isset($currentLesson) ? $currentLesson->section : null;
                        $levelsLabel = ['BASIC' => 'Basic', 'MEDIUM' => 'Medium', 'ADVANCED' => 'Advanced'];
                        $levelKey = $section->level ?? null;
                        $levelText = $levelKey && isset($levelsLabel[$levelKey]) ? $levelsLabel[$levelKey] : null;
                    @endphp
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between md:flex-wrap gap-4 mb-6">
                        <div class="space-y-2">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-verdigris-50 border border-verdigris-100 text-xs text-verdigris-700">
                                <span class="w-2 h-2 rounded-full bg-verdigris-500"></span>
                                <span>
                                    {{ $levelText ? 'Level ' . $levelText : 'Materi Kursus' }}
                                    @if($section)
                                    • {{ $section->title }}
                                    @endif
                                </span>
                            </div>
                            <h2 class="text-2xl font-extrabold text-charcoal-blue-700">{{ isset($currentLesson) ? $currentLesson->title : 'Deskripsi Kursus' }}</h2>
                        </div>
                        <div class="flex items-center gap-2">
                            @if(isset($currentLesson) && $currentLesson->github_url)
                            <a href="{{ $currentLesson->github_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-charcoal-blue-100 hover:bg-verdigris-50 text-charcoal-blue-700">GitHub</a>
                            @endif
                            @if(isset($currentLesson) && $currentLesson->download_url)
                            <a href="{{ $currentLesson->download_url }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">Unduh</a>
                            @endif
                        </div>
                    </div>
                    <div class="text-charcoal-blue-700 text-base leading-7 w-full max-w-none break-words whitespace-normal lesson-content">
                        @if($isMember)
                            <div class="lesson-body">
                                @if(isset($currentLesson) && $currentLesson->content)
                                    {!! $currentLesson->content !!}
                                @else
                                    {!! $course->content !!}
                                @endif
                            </div>
                        @else
                            <div class="lesson-body">
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags(isset($currentLesson) ? $currentLesson->content : ($course->content ?? $course->description)), 420) }}</p>
                                <div class="p-4 rounded-xl bg-verdigris-50 text-verdigris-700 border border-verdigris-100">
                                    Konten lengkap hanya untuk anggota komunitas terkait.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>
@endsection
