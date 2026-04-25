<x-guest-layout>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-black via-red-900 to-black">

    <div class="w-full max-w-md bg-black bg-opacity-90 border border-red-600 shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold text-white text-center mb-2">
            Create Account
        </h1>

        <p class="text-center text-red-400 mb-6">
            Register a new account
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" class="text-white" :value="__('Name')" />
                <x-text-input id="name"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400" />
            </div>

            <!-- Email -->
            <div class="mt-4">
                <x-input-label for="email" class="text-white" :value="__('Email')" />
                <x-text-input id="email"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" class="text-white" :value="__('Password')" />

                <x-text-input id="password"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="password"
                    name="password"
                    required />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" class="text-white" :value="__('Confirm Password')" />

                <x-text-input id="password_confirmation"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="password"
                    name="password_confirmation"
                    required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400" />
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between mt-6">

                <a class="text-sm text-red-400 hover:text-red-500" href="{{ route('login') }}">
                    Already registered?
                </a>

                <x-primary-button class="bg-red-600 hover:bg-red-700 text-white">
                    Register
                </x-primary-button>

            </div>

        </form>

    </div>

</div>

</x-guest-layout>