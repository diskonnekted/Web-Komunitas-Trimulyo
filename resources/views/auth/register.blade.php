<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Community (optional) -->
        <div class="mt-4">
            <x-input-label for="community_id" :value="__('Pilih Komunitas (opsional)')" />
            <select id="community_id" name="community_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-verdigris-500 focus:ring-verdigris-500">
                <option value="">— Tidak memilih —</option>
                @isset($communities)
                    @foreach($communities as $community)
                        <option value="{{ $community->id }}" @selected(old('community_id') == $community->id)>
                            {{ $community->name }}
                        </option>
                    @endforeach
                @endisset
            </select>
            <x-input-error :messages="$errors->get('community_id')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-verdigris-600 hover:text-verdigris-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-verdigris-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
