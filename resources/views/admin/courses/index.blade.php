<x-admin-layout>
    <x-slot name="header"></x-slot>

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <h3 class="text-lg font-semibold text-charcoal-blue-800 flex items-center gap-2">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-verdigris-100 text-verdigris-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13M3 6.75A2.25 2.25 0 015.25 4.5H11v15H5.25A2.25 2.25 0 013 17.25V6.75zM21 6.75A2.25 2.25 0 0018.75 4.5H13v15h5.75A2.25 2.25 0 0021 17.25V6.75z"/>
                </svg>
            </span>
            <span>Daftar Kursus & Materi</span>
        </h3>
        <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-verdigris-600 hover:bg-verdigris-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Kursus Baru
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="mb-6 bg-white p-4 rounded-lg shadow-sm border border-gray-100">
        <form action="{{ route('admin.courses.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau penulis..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
            </div>
            
            @if(auth()->user()->isSuperAdmin())
            <div class="sm:w-64">
                <select name="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                    <option value="">Semua Komunitas</option>
                    @foreach($communities as $community)
                        <option value="{{ $community->id }}" {{ request('community_id') == $community->id ? 'selected' : '' }}>{{ $community->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            
            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-charcoal-blue-600 hover:bg-charcoal-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-charcoal-blue-500 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Cari
            </button>
            
            @if(request('search') || request('community_id'))
            <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500 transition">
                Reset
            </a>
            @endif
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cover</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Komunitas</th>
                        @endif
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($courses as $course)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($course->image)
                                @if(filter_var($course->image, FILTER_VALIDATE_URL))
                                    <img class="h-12 w-20 rounded object-cover" src="{{ $course->image }}" alt="{{ $course->title }}">
                                @else
                                    <img class="h-12 w-20 rounded object-cover" src="{{ asset($course->image) }}" alt="{{ $course->title }}">
                                @endif
                            @else
                                <div class="h-12 w-20 rounded bg-charcoal-blue-100 flex items-center justify-center text-charcoal-blue-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-charcoal-blue-900">{{ $course->title }}</div>
                            <div class="text-sm text-gray-500 truncate w-48">{{ Str::limit($course->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $course->author ?? 'Admin' }}</div>
                        </td>
                        @if(auth()->user()->isSuperAdmin())
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $course->community->name ?? '-' }}
                        </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('courses.lms', $course->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3">Lihat</a>
                            <a href="{{ route('admin.courses.manage', $course->slug) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Kelola Kursus</a>
                            <a href="{{ route('admin.courses.edit', $course) }}" class="text-verdigris-600 hover:text-verdigris-900 mr-3">Edit</a>
                            
                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? '5' : '4' }}" class="px-6 py-4 text-center text-gray-500">
                            Belum ada kursus yang ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $courses->links() }}
        </div>
    </div>
</x-admin-layout>
