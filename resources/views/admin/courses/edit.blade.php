<x-admin-layout>
    <x-slot name="header">
        Edit Kursus
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Edit Detail Kursus</h3>
            </div>
            
            <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Kursus</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $course->title) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Community & Author -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="community_id" class="block text-sm font-medium text-gray-700 mb-1">Komunitas</label>
                        <select name="community_id" id="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                            @if(auth()->user()->isSuperAdmin())
                                <option value="">Pilih Komunitas</option>
                            @endif
                            @foreach($communities as $community)
                                <option value="{{ $community->id }}" {{ old('community_id', $course->community_id) == $community->id ? 'selected' : '' }}>{{ $community->name }}</option>
                            @endforeach
                        </select>
                        @error('community_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700 mb-1">Penulis/Instruktur</label>
                        <input type="text" name="author" id="author" value="{{ old('author', $course->author) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        @error('author')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Media (Video & Image) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="video_url" class="block text-sm font-medium text-gray-700 mb-1">Link Video (YouTube)</label>
                        <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $course->video_url) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        <p class="text-xs text-gray-500 mt-1">Masukkan link YouTube lengkap.</p>
                        @error('video_url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Gambar Sampul</label>
                        <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                        @if($course->image)
                            <div class="mt-2">
                                <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                                <img src="{{ filter_var($course->image, FILTER_VALIDATE_URL) ? $course->image : asset($course->image) }}" alt="Current Image" class="h-20 rounded">
                            </div>
                        @endif
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- File Attachment -->
                <div class="mb-4">
                    <label for="file_path" class="block text-sm font-medium text-gray-700 mb-1">File Materi (PDF/DOC/PPT)</label>
                    <input type="file" name="file_path" id="file_path" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @if($course->file_path)
                        <div class="mt-2 text-sm text-gray-600">
                            File saat ini: <a href="{{ asset($course->file_path) }}" target="_blank" class="text-blue-600 hover:underline">Unduh File</a>
                        </div>
                    @endif
                    @error('file_path')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description (Short) -->
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content (WYSIWYG) -->
                <div class="mb-6">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten Lengkap</label>
                    <input id="content" type="hidden" name="content" value="{{ old('content', $course->content) }}">
                    <trix-editor input="content" class="trix-content min-h-[300px] rounded-md border-gray-300"></trix-editor>
                    @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.courses.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Batal</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Trix Editor CSS & JS -->
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        .trix-button-group--file-tools { display: none !important; }
        trix-editor {
            background-color: white;
        }
    </style>
</x-admin-layout>
