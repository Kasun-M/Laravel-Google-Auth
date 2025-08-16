<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <div class="h-"></div>

        <!-- Continue with Google Button -->
        <div class="mt-4 flex justify-center">
            <a href="{{ route('google.redirect') }}"
                class="flex justify-center items-center px-4 py-2 text-sm bg-blue-900 dark:bg-gray-900 text-white font-medium rounded-md shadow border border-gray-400 dark:border-gray-600 hover:border-indigo-500 focus:border-blue-500 focus:outline-none transition-colors duration-150 gap-3 w-64">
                <!-- Google G Logo -->
                <svg class="w-5 h-5 mr-4" viewBox="0 0 533.5 544.3" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#4285F4" d="M533.5 278.4c0-17.6-1.5-35.1-4.7-52.2H272v98.7h146.9c-6.3 34-25.1 62.8-53.6 82.1l86.5 67c50.6-46.6 81.7-115.3 81.7-195.6z"/>
                    <path fill="#34A853" d="M272 544.3c72.7 0 133.7-24.1 178.3-65.2l-86.5-67c-24.1 16.3-54.8 26-91.8 26-70.7 0-130.7-47.8-152.1-111.9l-89.3 69.3C66.9 486.5 162.1 544.3 272 544.3z"/>
                    <path fill="#FBBC05" d="M119.9 326.2c-10.8-32-10.8-66.4 0-98.4l-89.3-69.3c-39.3 77.6-39.3 169.9 0 247.5l89.3-69.8z"/>
                    <path fill="#EA4335" d="M272 107.7c38.9-.6 76.4 13.9 104.7 39.6l78.2-78.2C406.4 24.7 345.4-.3 272 0 162.1 0 66.9 57.8 30.6 145.9l89.3 69.3c21.4-64.1 81.4-111.9 152.1-111.9z"/>
                </svg>
                <span>Continue with Google</span>
            </a>
        </div>
    </form>

    <div class="h-14"></div>
</x-guest-layout>
