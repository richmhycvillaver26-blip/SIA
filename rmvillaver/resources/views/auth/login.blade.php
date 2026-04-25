<x-guest-layout>

<div class="min-h-screen w-full flex items-center justify-center bg-gradient-to-br from-black via-red-900 to-black">

    <div class="w-full max-w-md bg-black bg-opacity-90 border border-red-600 shadow-xl rounded-2xl p-8">

        <h1 class="text-3xl font-bold text-white text-center mb-2">
            Welcome Back
        </h1>

        <p class="text-center text-red-400 mb-6">
            Login to your account
        </p>

        <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" class="text-white" :value="__('Email')" />

                <x-text-input id="email"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" class="text-white" :value="__('Password')" />

                <x-text-input id="password"
                    class="block mt-1 w-full bg-gray-900 text-white border-red-500 focus:border-red-600 focus:ring-red-600"
                    type="password"
                    name="password"
                    required />
            </div>

            <!-- Remember -->
            <div class="block mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" class="rounded border-red-600 text-red-600">
                    <span class="ms-2 text-sm text-gray-300">Remember me</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6">

                <a class="text-sm text-red-400 hover:text-red-500" href="{{ route('password.request') }}">
                    Forgot Password?
                </a>

                <x-primary-button class="bg-red-600 hover:bg-red-700 text-white">
                    Log in
                </x-primary-button>

            </div>

        </form>

    </div>

</div>

</x-guest-layout>