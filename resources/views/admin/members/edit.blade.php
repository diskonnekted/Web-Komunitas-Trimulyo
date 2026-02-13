<x-admin-layout>
    <x-slot name="header">
        Edit Member: {{ $member->name }}
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Member Details</h3>
            </div>
            
            <form action="{{ route('admin.members.update', $member) }}" method="POST" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $member->name) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $member->email) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password (Leave blank to keep current)</label>
                    <input type="password" name="password" id="password" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                        <select name="role" id="role" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                            <option value="user" {{ old('role', $member->role) == 'user' ? 'selected' : '' }}>User</option>
                            @if(auth()->user()->isSuperAdmin())
                            <option value="community_admin" {{ old('role', $member->role) == 'community_admin' ? 'selected' : '' }}>Community Admin</option>
                            <option value="super_admin" {{ old('role', $member->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                            @else
                            <option value="community_admin" {{ old('role', $member->role) == 'community_admin' ? 'selected' : '' }}>Community Admin (Assistant)</option>
                            @endif
                        </select>
                        @error('role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(auth()->user()->isSuperAdmin())
                    <div>
                        <label for="community_id" class="block text-sm font-medium text-gray-700 mb-1">Community (Optional)</label>
                        <select name="community_id" id="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                            <option value="">None (General User)</option>
                            @foreach($communities as $community)
                                <option value="{{ $community->id }}" {{ old('community_id', $member->community_id) == $community->id ? 'selected' : '' }}>{{ $community->name }}</option>
                            @endforeach
                        </select>
                        @error('community_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.members.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Cancel</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Update Member</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
