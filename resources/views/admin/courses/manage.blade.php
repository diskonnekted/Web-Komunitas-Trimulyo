@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-charcoal-blue-50/60 py-8">
    <div class="container mx-auto px-4">
        <style>
            @media (min-width: 768px) {
                .mg-layout { display: flex; align-items: flex-start; gap: 2rem; }
                .mg-side { flex: 0 0 40%; max-width: 40%; }
                .mg-main { flex: 0 0 60%; max-width: 60%; min-width: 0; }
            }
            .ck-editor, .ck-editor * {
                max-width: 100% !important;
            }
            .ck-editor {
                width: 100% !important;
            }
            .ck-editor__editable {
                min-height: 240px;
            }
        </style>

        <div class="relative rounded-2xl overflow-hidden shadow-lg mb-6 h-40 md:h-48">
            <img src="{{ $course->image ?: url('trimulyo.webp') }}" alt="{{ $course->title }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-charcoal-blue-900/60 via-charcoal-blue-800/40 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-5 md:p-6 flex items-center justify-between">
                <h1 class="text-xl md:text-2xl font-extrabold text-white drop-shadow">Kelola Kursus: {{ $course->title }}</h1>
                <a href="{{ route('courses.lms', $course->slug) }}" class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/90 text-charcoal-blue-800 hover:bg-white shadow">Lihat Halaman Belajar</a>
            </div>
        </div>

        <div class="mg-layout">
            <div class="mg-side space-y-6">
                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
                    <h2 class="font-bold text-charcoal-blue-700 mb-4">Tambah Section</h2>
                    <form method="POST" action="{{ route('admin.courses.sections.store', $course->slug) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm text-charcoal-blue-600 mb-1">Judul</label>
                            <input name="title" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" required />
                        </div>
                        <div>
                            <label class="block text-sm text-charcoal-blue-600 mb-1">Level</label>
                            <select name="level" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500">
                                @foreach($levels as $k=>$v)
                                <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="px-4 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">Simpan Section</button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow border border-gray-100 p-6">
                    <h2 class="font-bold text-charcoal-blue-700 mb-4">Tambah Lesson</h2>
                    <form method="POST" action="{{ route('admin.courses.lessons.store', $course->slug) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm text-charcoal-blue-600 mb-1">Section</label>
                            <select name="section_id" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500">
                                @foreach($course->sections as $section)
                                <option value="{{ $section->id }}">{{ $section->title }} ({{ $section->level }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm text-charcoal-blue-600 mb-1">Judul</label>
                            <input name="title" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" required />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input name="video_url" placeholder="YouTube embed URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                            <input name="github_url" placeholder="GitHub URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                            <input name="download_url" placeholder="Download URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500 md:col-span-2" />
                        </div>
                        <textarea name="content" rows="5" placeholder="Konten HTML singkat" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500"></textarea>
                        <button class="px-4 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">Simpan Lesson</button>
                    </form>
                </div>
            </div>

            <div class="mg-main space-y-6">
                @foreach(['BASIC'=>'Basic','MEDIUM'=>'Medium','ADVANCED'=>'Advanced'] as $lvlKey => $lvlLabel)
                <div class="bg-white rounded-2xl shadow border border-gray-100">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-charcoal-blue-700">{{ $lvlLabel }}</h3>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($course->sections->where('level',$lvlKey) as $section)
                        <div class="p-6">
                            <div class="mb-3">
                                <form id="section-form-{{ $section->id }}" method="POST" action="{{ route('admin.courses.sections.update', [$course->slug, $section->id]) }}" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <input name="title" value="{{ $section->title }}" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                        <select name="level" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500">
                                            @foreach($levels as $k=>$v)
                                            <option value="{{ $k }}" @if($k===$section->level) selected @endif>{{ $v }}</option>
                                            @endforeach
                                        </select>
                                        <div class="flex items-center gap-2">
                                            <input type="number" name="position" value="{{ $section->position }}" class="w-24 rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                            <label class="inline-flex items-center gap-2 text-sm">
                                                <input type="checkbox" name="is_published" value="1" @if($section->is_published) checked @endif />
                                                Publik
                                            </label>
                                        </div>
                                    </div>
                                </form>
                                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-end gap-2">
                                    <button type="submit" form="section-form-{{ $section->id }}" class="px-3 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">Simpan</button>
                                    <form method="POST" action="{{ route('admin.courses.sections.destroy', [$course->slug, $section->id]) }}" onsubmit="return confirm('Hapus section?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button class="px-3 py-2 rounded-xl bg-red-600 text-white hover:bg-red-700">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <div class="space-y-2">
                                @foreach($section->lessons as $lesson)
                                <div class="p-4 rounded-xl border border-gray-100 flex flex-col gap-2">
                                    <form id="lesson-form-{{ $lesson->id }}" method="POST" action="{{ route('admin.courses.lessons.update', [$course->slug, $lesson->id]) }}" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <input name="title" value="{{ $lesson->title }}" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                            <select name="section_id" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500">
                                                @foreach($course->sections as $opt)
                                                <option value="{{ $opt->id }}" @if($opt->id===$lesson->section_id) selected @endif>{{ $opt->title }}</option>
                                                @endforeach
                                            </select>
                                            <input name="video_url" value="{{ $lesson->video_url }}" placeholder="YouTube embed URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500 md:col-span-2" />
                                            <input name="github_url" value="{{ $lesson->github_url }}" placeholder="GitHub URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                            <input name="download_url" value="{{ $lesson->download_url }}" placeholder="Download URL" class="rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                            <div class="md:col-span-2 w-full">
                                                <textarea name="content" rows="6" placeholder="Konten HTML singkat" class="w-full rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500">{{ $lesson->content }}</textarea>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <form>
                                                <input type="number" name="position" value="{{ $lesson->position }}" form="lesson-form-{{ $lesson->id }}" class="w-24 rounded-xl border-gray-200 focus:border-verdigris-500 focus:ring-verdigris-500" />
                                            </form>
                                            <label class="inline-flex items-center gap-2 text-sm">
                                                <input type="checkbox" name="is_published" value="1" @if($lesson->is_published) checked @endif form="lesson-form-{{ $lesson->id }}" />
                                                Publik
                                            </label>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="submit" form="lesson-form-{{ $lesson->id }}" class="px-3 py-2 rounded-xl bg-verdigris-600 text-white hover:bg-verdigris-700">Simpan</button>
                                            <form method="POST" action="{{ route('admin.courses.lessons.destroy', [$course->slug, $lesson->id]) }}" onsubmit="return confirm('Hapus lesson?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-3 py-2 rounded-xl bg-red-600 text-white hover:bg-red-700">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.3.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('textarea[name="content"]').forEach(area => {
    ClassicEditor.create(area).then(editor => {
      const form = area.closest('form');
      if (form) {
        form.addEventListener('submit', () => { area.value = editor.getData(); });
      }
    }).catch(() => {});
  });
});
</script>
@endsection
