<x-guest-layout>
    <div class="text-center mb-8">
        {{-- Logo met eten-icoon (Lucide icon of eigen afbeelding) --}}
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="mx-auto h-16 w-16 text-indigo-600" 
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                  d="M12 3v18m-6-9h12M4.5 6.75h15m-15 10.5h15" />
        </svg>
        <h1 class="mt-4 text-2xl font-bold text-gray-900">Welkom bij Maaltijdplanner</h1>
        <p class="mt-1 text-sm text-gray-600">Log in om je weekmenu en profiel te beheren</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full"
                          type="email"
                          name="email"
                          :value="old('email')"
                          required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Wachtwoord')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox"
                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                   name="remember">
            <label for="remember_me" class="ms-2 text-sm text-gray-600">
                {{ __('Onthoud mij') }}
            </label>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-indigo-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" 
                   href="{{ route('password.request') }}">
                    {{ __('Wachtwoord vergeten?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Inloggen') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Register link -->
    <p class="mt-6 text-center text-sm text-gray-600">
        Nog geen account?
        <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">
            Maak er één aan
        </a>
    </p>
</x-guest-layout>
