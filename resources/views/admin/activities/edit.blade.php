<x-admin-layout>
    <x-slot name="header">
        Edit Activity: {{ $activity->title }}
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-charcoal-blue-800">Activity Details</h3>
            </div>
            
            <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $activity->title) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date & Time</label>
                        <input type="datetime-local" name="date" id="date" value="{{ old('date', $activity->date->format('Y-m-d\TH:i')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                        @error('date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $activity->location) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                        @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select name="category" id="category" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>
                            <option value="">Select Category</option>
                            <option value="KEGIATAN" {{ old('category', $activity->category) == 'KEGIATAN' ? 'selected' : '' }}>KEGIATAN</option>
                            <option value="RAPAT" {{ old('category', $activity->category) == 'RAPAT' ? 'selected' : '' }}>RAPAT</option>
                            <option value="SOSIALISASI" {{ old('category', $activity->category) == 'SOSIALISASI' ? 'selected' : '' }}>SOSIALISASI</option>
                            <option value="PELATIHAN" {{ old('category', $activity->category) == 'PELATIHAN' ? 'selected' : '' }}>PELATIHAN</option>
                            <option value="LAINNYA" {{ old('category', $activity->category) == 'LAINNYA' ? 'selected' : '' }}>LAINNYA</option>
                        </select>
                        @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="organizer" class="block text-sm font-medium text-gray-700 mb-1">Organizer (Optional)</label>
                        <input type="text" name="organizer" id="organizer" value="{{ old('organizer', $activity->organizer) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        @error('organizer')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                @if(auth()->user()->isSuperAdmin())
                <div class="mb-4">
                    <label for="community_id" class="block text-sm font-medium text-gray-700 mb-1">Community (Optional)</label>
                    <select name="community_id" id="community_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50">
                        <option value="">None (General Activity)</option>
                        @foreach($communities as $community)
                            <option value="{{ $community->id }}" {{ old('community_id', $activity->community_id) == $community->id ? 'selected' : '' }}>{{ $community->name }}</option>
                        @endforeach
                    </select>
                    @error('community_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                @endif

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" id="description" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring focus:ring-verdigris-200 focus:ring-opacity-50" required>{{ old('description', $activity->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image (Optional)</label>
                    @if($activity->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $activity->image) }}" alt="Current Image" class="h-20 w-20 object-cover rounded-md">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-verdigris-50 file:text-verdigris-700 hover:file:bg-verdigris-100">
                    @error('image')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('admin.activities.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300 transition duration-150 ease-in-out">Cancel</a>
                    <button type="submit" class="bg-verdigris-600 text-white px-4 py-2 rounded-md hover:bg-verdigris-700 transition duration-150 ease-in-out">Update Activity</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
