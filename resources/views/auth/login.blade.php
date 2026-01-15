<x-guest-layout>
    <div class="">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">
            
            <!-- Logo / Title -->
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-pink-600">Kosmetik Store</h1>
                <p class="text-gray-500 text-sm mt-1">Silakan login ke akun kamu</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email -->
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full rounded-lg"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" value="Password" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full rounded-lg"
                        type="password"
                        name="password"
                        required
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

               <!-- Remember & Register -->
<div class="flex items-center justify-between text-sm">
    <label class="flex items-center">
        <input type="checkbox" name="remember" class="rounded text-pink-500 focus:ring-pink-400">
        <span class="ml-2 text-gray-600">Remember me</span>
    </label>

    <a href="{{ route('register') }}" class="text-pink-500 hover:underline font-medium">
        Belum punya akun?
    </a>
</div>


                <!-- Button -->
                <button
                    type="submit"
                    class="w-full bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 rounded-lg transition duration-200"
                >
                    Login
                </button>
            </form>

            <!-- Footer -->
            <div class="text-center text-xs text-gray-400 mt-6">
                © {{ date('Y') }} Kosmetik Store. All rights reserved.
            </div>
        </div>
    </div>
</x-guest-layout>
