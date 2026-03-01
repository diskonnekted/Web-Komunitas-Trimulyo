<x-admin-layout>
    <x-slot name="header"></x-slot>

    <div class="mb-6">
        <h3 class="text-lg font-semibold text-charcoal-blue-800 flex items-center gap-2">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-verdigris-100 text-verdigris-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M4 11h16M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2"/>
                </svg>
            </span>
            <span>Daftar Aktivitas & Kegiatan</span>
        </h3>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <form action="{{ route('admin.activities.index') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">
                <!-- Search Input -->
                <div class="col-span-12 md:col-span-4 lg:col-span-3">
                    <label for="search" class="block text-sm font-medium text-charcoal-blue-600 mb-1">Pencarian</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                            class="pl-10 block w-full rounded-lg border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50 text-sm" 
                            placeholder="Judul, lokasi...">
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="col-span-6 md:col-span-3 lg:col-span-2">
                    <label for="category" class="block text-sm font-medium text-charcoal-blue-600 mb-1">Kategori</label>
                    <select name="category" id="category" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50 text-sm">
                        <option value="">Semua</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                {{ str_replace('_', ' ', $category) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Community Filter (SuperAdmin Only) -->
                @if(auth()->user()->isSuperAdmin())
                <div class="col-span-6 md:col-span-3 lg:col-span-3">
                    <label for="community_id" class="block text-sm font-medium text-charcoal-blue-600 mb-1">Komunitas</label>
                    <select name="community_id" id="community_id" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50 text-sm">
                        <option value="">Semua Komunitas</option>
                        @foreach($communities as $community)
                            <option value="{{ $community->id }}" {{ request('community_id') == $community->id ? 'selected' : '' }}>
                                {{ $community->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Date Range Filter -->
                <div class="col-span-6 md:col-span-2 lg:col-span-2">
                    <label for="start_date" class="block text-sm font-medium text-charcoal-blue-600 mb-1">Mulai</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50 text-sm">
                </div>

                <div class="col-span-6 md:col-span-2 lg:col-span-2">
                    <label for="end_date" class="block text-sm font-medium text-charcoal-blue-600 mb-1">Selesai</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50 text-sm">
                </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.activities.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-verdigris-600 hover:bg-verdigris-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add New Activity
                </a>
                <a href="{{ route('admin.activities.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500 transition">
                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    Reset
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-charcoal-blue-600 hover:bg-charcoal-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-charcoal-blue-500 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Terapkan Filter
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Community</th>
                        @endif
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($activities as $activity)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($activity->image)
                                <img class="h-10 w-10 rounded object-cover" src="{{ $activity->featured_image }}" alt="{{ $activity->title }}">
                            @else
                                <div class="h-10 w-10 rounded bg-charcoal-blue-100 flex items-center justify-center text-charcoal-blue-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-charcoal-blue-900">{{ $activity->title }}</div>
                            <div class="flex items-center gap-2">
                                <div class="text-sm text-gray-500 truncate w-48">
                                    {{ Str::limit(strip_tags($activity->description), 50) }}
                                </div>
                                @if($activity->speaker_name || $activity->speaker_institution || $activity->speaker_expertise)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-verdigris-100 text-verdigris-800 border border-verdigris-200">
                                        Narasumber
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $activity->date->format('d M Y, H:i') }}</div>
                            <div class="text-sm text-gray-500">{{ $activity->location }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-tuscan-sun-100 text-tuscan-sun-800">
                                {{ $activity->category }}
                            </span>
                        </td>
                        @if(auth()->user()->isSuperAdmin())
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $activity->community->name ?? 'General' }}
                        </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.activities.edit', $activity) }}" class="text-verdigris-600 hover:text-verdigris-900 mr-3">Edit</a>
                            
                            <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? '6' : '5' }}" class="px-6 py-4 text-center text-gray-500">
                            No activities found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $activities->links() }}
        </div>
    </div>
</x-admin-layout>
