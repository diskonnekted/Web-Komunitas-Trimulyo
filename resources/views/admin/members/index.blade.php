<x-admin-layout>
    <x-slot name="header"></x-slot>

    <div class="mb-6">
        <h3 class="text-lg font-medium text-charcoal-blue-800">
            @if(auth()->user()->isSuperAdmin())
                Daftar Anggota Komunitas
            @else
                Anggota Komunitas {{ auth()->user()->community->name ?? '' }}
            @endif
        </h3>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form action="{{ route('admin.members.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Role Filter -->
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <select name="role" id="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                    <option value="">Semua Role</option>
                    <option value="admin_komunitas" {{ request('role') == 'admin_komunitas' ? 'selected' : '' }}>Admin Komunitas</option>
                    <option value="anggota" {{ request('role') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="pengurus_komunitas" {{ request('role') == 'pengurus_komunitas' ? 'selected' : '' }}>Pengurus Komunitas</option>
                    @if(auth()->user()->isSuperAdmin())
                    <option value="super_admin" {{ request('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    @endif
                </select>
            </div>

            <!-- Community Filter (SuperAdmin Only) -->
            @if(auth()->user()->isSuperAdmin())
            <div>
                <label for="community_id" class="block text-sm font-medium text-gray-700 mb-1">Komunitas</label>
                <select name="community_id" id="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                    <option value="">Semua Komunitas</option>
                    @foreach($communities as $community)
                        <option value="{{ $community->id }}" {{ request('community_id') == $community->id ? 'selected' : '' }}>
                            {{ $community->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Search Input -->
            <div class="{{ auth()->user()->isSuperAdmin() ? '' : 'md:col-span-2' }}">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Pencarian</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
            </div>

            <!-- Filter Actions -->
            <div class="md:col-span-3 flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.members.create') }}" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">
                    Add New Member
                </a>
                <a href="{{ route('admin.members.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-150 ease-in-out">
                    Reset
                </a>
                <button type="submit" class="bg-charcoal-blue-600 text-white px-4 py-2 rounded-md hover:bg-charcoal-blue-700 transition duration-150 ease-in-out">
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
    
    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
    @endif

    <div class="bg-white/80 backdrop-blur rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-verdigris-50 to-tuscan-sun-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Avatar</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Role</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Komunitas</th>
                        @endif
                        <th class="px-6 py-4 text-left text-xs font-bold text-charcoal-blue-600 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($members as $member)
                    <tr class="hover:bg-gray-50/70 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="h-12 w-12 rounded-full bg-gradient-to-tr from-verdigris-500 to-tuscan-sun-400 p-0.5 shadow ring-1 ring-verdigris-100">
                                <div class="h-full w-full rounded-full bg-white overflow-hidden flex items-center justify-center text-charcoal-blue-700 font-bold">
                                    @if($member->avatar_url)
                                        <img src="{{ $member->avatar_url }}" alt="Avatar" class="h-full w-full object-cover">
                                    @else
                                        <img src="{{ asset('images/default-avatar.svg') }}" alt="Avatar" class="h-full w-full object-cover p-2">
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-charcoal-blue-900">{{ $member->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $member->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $member->role === 'super_admin' ? 'bg-red-100 text-red-800' : ($member->role === 'community_admin' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                {{ ucfirst(str_replace('_', ' ', $member->role)) }}
                            </span>
                        </td>
                        @if(auth()->user()->isSuperAdmin())
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $member->community->name ?? 'General' }}
                        </td>
                        @endif
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.members.edit', $member) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-verdigris-50 text-verdigris-700 hover:bg-verdigris-100 border border-verdigris-100 transition-colors mr-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2M4 21v-2a4 4 0 014-4h8a4 4 0 014 4v2M7 7l10 10M7 17l10-10"/></svg>
                                Edit
                            </a>
                            @if(auth()->user()->id !== $member->id)
                            <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus anggota ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-red-50 text-red-700 hover:bg-red-100 border border-red-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-1-3H10a2 2 0 00-2 2v1h8V6a2 2 0 00-2-2z"/></svg>
                                    Delete
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() ? '6' : '5' }}" class="px-6 py-4 text-center text-gray-500">
                            No members found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-white/60">
            {{ $members->links() }}
        </div>
    </div>
</x-admin-layout>
