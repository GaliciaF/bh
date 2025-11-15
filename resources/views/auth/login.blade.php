<x-guest-layout>
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 mx-auto">
        <h1 class="text-3xl font-bold text-center mb-6">JBRC Boarding House</h1>
        <h2 class="text-xl text-center mb-6">Login</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-2 mb-4 rounded">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Admin Favorite Color (shown dynamically) -->
            <div class="mb-4" id="favoriteColorDiv" style="display:none;">
                <x-input-label for="favorite_color" :value="__('Favorite Color')" />
                <x-text-input id="favorite_color" name="favorite_color" :value="old('favorite_color')" />
                <x-input-error :messages="$errors->get('favorite_color')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="mb-4 flex items-center justify-between">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="mr-2">
                    {{ __('Remember Me') }}
                </label>

                <a href="{{ route('password.request') }}" class="text-blue-500 hover:underline text-sm">
                    {{ __('Forgot Password?') }}
                </a>
            </div>

            <!-- Submit -->
            <x-primary-button class="w-full">
                {{ __('Log in') }}
            </x-primary-button>
        </form>

        <p class="mt-6 text-center text-gray-600">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Register</a>
        </p>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const favoriteColorDiv = document.getElementById('favoriteColorDiv');

        emailInput.addEventListener('blur', async () => {
            const email = emailInput.value;
            if (!email) return;

            const response = await fetch(`/check-admin?email=${email}`);
            const data = await response.json();

            favoriteColorDiv.style.display = data.isAdmin ? 'block' : 'none';
        });
    </script>
</x-guest-layout>
