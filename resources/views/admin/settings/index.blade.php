<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-charcoal-blue-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-charcoal-blue-900">
                    <h3 class="text-lg font-medium leading-6 text-charcoal-blue-900 mb-4">General Settings</h3>

                    @if (session('success'))
                        <div class="bg-verdigris-100 border border-verdigris-400 text-verdigris-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- App Name -->
                        <div class="mb-4">
                            <label for="app_name" class="block text-sm font-medium text-charcoal-blue-700">Application Name / Community Name</label>
                            <input type="text" name="app_name" id="app_name" value="{{ $settings['app_name'] ?? old('app_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-charcoal-blue-500 focus:ring-charcoal-blue-500 sm:text-sm">
                            @error('app_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- App Logo -->
                        <div class="mb-4">
                            <label for="app_logo" class="block text-sm font-medium text-charcoal-blue-700">Logo</label>
                            @if(isset($settings['app_logo']))
                                <div class="mt-2 mb-2">
                                    <img src="{{ asset('storage/' . $settings['app_logo']) }}" alt="Current Logo" class="h-20 w-auto object-contain">
                                </div>
                            @endif
                            <input type="file" name="app_logo" id="app_logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-charcoal-blue-50 file:text-charcoal-blue-700 hover:file:bg-charcoal-blue-100">
                            @error('app_logo')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- App Address -->
                        <div class="mb-4">
                            <label for="app_address" class="block text-sm font-medium text-charcoal-blue-700">Address</label>
                            <input type="text" name="app_address" id="app_address" value="{{ $settings['app_address'] ?? old('app_address') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-charcoal-blue-500 focus:ring-charcoal-blue-500 sm:text-sm">
                            @error('app_address')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- App Description/Info -->
                        <div class="mb-4">
                            <label for="app_description" class="block text-sm font-medium text-charcoal-blue-700">Description / Other Info</label>
                            <textarea name="app_description" id="app_description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-charcoal-blue-500 focus:ring-charcoal-blue-500 sm:text-sm">{{ $settings['app_description'] ?? old('app_description') }}</textarea>
                            @error('app_description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Theme Selection -->
                        <div class="mb-6">
                            <label for="app_theme" class="block text-sm font-medium text-charcoal-blue-700">Color Scheme</label>
                            <select name="app_theme" id="app_theme" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-charcoal-blue-500 focus:ring-charcoal-blue-500 sm:text-sm">
                                @foreach($themes as $key => $label)
                                    <option value="{{ $key }}" {{ (old('app_theme') ?? $settings['app_theme'] ?? 'default') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Select a color theme for the admin dashboard and public site.</p>
                            @error('app_theme')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-charcoal-blue-600 border border-transparent rounded-md shadow-sm py-2 px-4 inline-flex justify-center text-sm font-medium text-white hover:bg-charcoal-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-charcoal-blue-500">
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
