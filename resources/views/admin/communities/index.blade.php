<x-admin-layout>
    <x-slot name="header"></x-slot>

    <div class="mb-6">
        <h3 class="text-lg font-semibold text-charcoal-blue-800 mb-4 flex items-center gap-2">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-verdigris-100 text-verdigris-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-5m0 0l-7 7M7 4H4a2 2 0 00-2 2v3a2 2 0 002 2h3a2 2 0 002-2V6a2 2 0 00-2-2zm13 0h-3a2 2 0 00-2 2v3a2 2 0 002 2h3a2 2 0 002-2V6a2 2 0 00-2-2zM7 15H4a2 2 0 00-2 2v3a2 2 0 002 2h3a2 2 0 002-2v-3a2 2 0 00-2-2z"/>
                </svg>
            </span>
            <span>Daftar Komunitas</span>
        </h3>
        <div class="bg-white rounded-xl shadow p-4">
            <form action="{{ route('admin.communities.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        <option value="">Semua Kategori</option>
                        @isset($categories)
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ ucfirst(strtolower($cat)) }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/desk/kategori..." 
                        class="w-full px-4 py-2 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-verdigris-500 focus:border-transparent">
                </div>
                <div class="flex justify-end gap-2 md:col-span-1">
                    <a href="{{ route('admin.communities.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition">Reset</a>
                    <button type="submit" class="bg-charcoal-blue-600 text-white px-4 py-2 rounded-md hover:bg-charcoal-blue-700 transition">Terapkan</button>
                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.communities.create') }}" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition">Add New</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-verdigris-100 border border-verdigris-400 text-verdigris-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <form action="{{ route('admin.communities.bulk_destroy') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komunitas yang dipilih?');">
            @csrf
            @method('DELETE')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                @if(auth()->user()->isSuperAdmin())
                                <input type="checkbox" id="select-all-communities" class="rounded border-gray-300 text-verdigris-600 focus:ring-verdigris-500">
                                @endif
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($communities as $community)
                        <tr>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if(auth()->user()->isSuperAdmin())
                                <input type="checkbox" name="ids[]" value="{{ $community->id }}" class="community-checkbox rounded border-gray-300 text-verdigris-600 focus:ring-verdigris-500">
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                            @if($community->image)
                                @if(filter_var($community->image, FILTER_VALIDATE_URL))
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ $community->image }}" alt="{{ $community->name }}">
                                @else
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $community->image) }}" alt="{{ $community->name }}">
                                @endif
                            @else
                                <div class="h-10 w-10 rounded-full bg-charcoal-blue-100 flex items-center justify-center text-charcoal-blue-500 font-bold">
                                    {{ substr($community->name, 0, 1) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-charcoal-blue-900">{{ $community->name }}</div>
                            <div class="text-sm text-gray-500 truncate w-48">{{ Str::limit(strip_tags($community->description), 50) }}</div>
                        </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-tuscan-sun-100 text-tuscan-sun-800">
                                    {{ $community->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $community->contact }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-3">
                                <a href="{{ route('communities.show', $community) }}" class="text-charcoal-blue-600 hover:text-charcoal-blue-900">Lihat</a>
                                <a href="{{ route('admin.communities.edit', $community) }}" class="text-verdigris-600 hover:text-verdigris-900">Ubah</a>
                                
                                @if(auth()->user()->isSuperAdmin())
                                <form action="{{ route('admin.communities.destroy', $community) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus komunitas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 ml-3">Hapus</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                Data komunitas tidak ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between px-6 py-4 border-t border-gray-200">
                <div>
                    {{ $communities->links() }}
                </div>
                @if(auth()->user()->isSuperAdmin())
                <button type="submit" class="ml-4 inline-flex items-center px-4 py-2 border border-red-600 text-red-600 rounded-md text-sm font-semibold hover:bg-red-600 hover:text-white transition disabled:opacity-40 disabled:cursor-not-allowed" id="bulk-delete-button" disabled>
                    Hapus Terpilih
                </button>
                @endif
            </div>
        </form>
    </div>
    @if(auth()->user()->isSuperAdmin())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('select-all-communities');
            const checkboxes = document.querySelectorAll('.community-checkbox');
            const bulkButton = document.getElementById('bulk-delete-button');

            function updateBulkState() {
                const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
                if (bulkButton) {
                    bulkButton.disabled = !anyChecked;
                }
                if (selectAll) {
                    selectAll.checked = anyChecked && Array.from(checkboxes).every(cb => cb.checked);
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => cb.checked = selectAll.checked);
                    updateBulkState();
                });
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateBulkState);
            });
        });
    </script>
    @endif
</x-admin-layout>
