<x-admin-layout>
    <x-slot name="header">
        Communities
    </x-slot>

    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-medium text-charcoal-blue-800">Community List</h3>
        @if(auth()->user()->isSuperAdmin())
        <a href="{{ route('admin.communities.create') }}" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">
            Add New Community
        </a>
        @endif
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($communities as $community)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($community->image)
                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $community->image) }}" alt="{{ $community->name }}">
                            @else
                                <div class="h-10 w-10 rounded-full bg-charcoal-blue-100 flex items-center justify-center text-charcoal-blue-500 font-bold">
                                    {{ substr($community->name, 0, 1) }}
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-charcoal-blue-900">{{ $community->name }}</div>
                            <div class="text-sm text-gray-500 truncate w-48">{{ Str::limit($community->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-tuscan-sun-100 text-tuscan-sun-800">
                                {{ $community->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $community->contact }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <a href="{{ route('admin.communities.edit', $community) }}" class="text-verdigris-600 hover:text-verdigris-900 mr-3">Edit</a>
                            
                            @if(auth()->user()->isSuperAdmin())
                            <form action="{{ route('admin.communities.destroy', $community) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this community?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No communities found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $communities->links() }}
        </div>
    </div>
</x-admin-layout>
