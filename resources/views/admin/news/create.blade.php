<x-admin-layout>
    <x-slot name="header">
        Add New Article
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Article Details</h3>
            </div>
            
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                            <option value="">Select Category</option>
                            <option value="Berita" {{ old('category') == 'Berita' ? 'selected' : '' }}>Berita</option>
                            <option value="Pengumuman" {{ old('category') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="Kegiatan" {{ old('category') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="Artikel" {{ old('category') == 'Artikel' ? 'selected' : '' }}>Artikel</option>
                        </select>
                        @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Published Date (Leave blank for now)</label>
                        <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        @error('published_at')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="content" id="content" rows="10" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Cover Image (Optional)</label>
                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.news.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Cancel</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Save Article</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
