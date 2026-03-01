<x-admin-layout>
    <x-slot name="header">
        News Management
    </x-slot>

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h3 class="text-lg font-medium text-charcoal-blue-800">News List</h3>
        <a href="{{ route('admin.news.create') }}" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">
            Add New Article
        </a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form action="{{ route('admin.news.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Category Filter -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search Input -->
            <div>
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Judul atau konten..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
            </div>

            <!-- Filter Actions -->
            <div class="flex items-end gap-2">
                <a href="{{ route('admin.news.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-150 ease-in-out h-10 flex items-center">
                    Reset
                </a>
                <button type="submit" class="bg-charcoal-blue-600 text-white px-4 py-2 rounded-md hover:bg-charcoal-blue-700 transition duration-150 ease-in-out h-10 flex items-center">
                    Cari
                </button>
            </div>
        </form>
    </div>

    @if(session('success'))
    <div class="bg-verdigris-100 border border-verdigris-400 text-verdigris-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published At</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($news as $article)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($article->image)
                                <img class="h-10 w-10 rounded object-cover" src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}">
                            @else
                                <div class="h-10 w-10 rounded bg-charcoal-blue-100 flex items-center justify-center text-charcoal-blue-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                    </svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-charcoal-blue-900">{{ Str::limit($article->title, 40) }}</div>
                            <div class="text-sm text-gray-500">{{ $article->author }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-tuscan-sun-100 text-tuscan-sun-800">
                                {{ $article->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $article->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $article->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('news.show', $article->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                            <a href="{{ route('admin.news.edit', $article) }}" class="text-verdigris-600 hover:text-verdigris-900 mr-3">Edit</a>
                            
                            <form action="{{ route('admin.news.destroy', $article) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            No news articles found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $news->links() }}
        </div>
    </div>
</x-admin-layout>
