<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 reveal" style="--delay: 0.05s" :status="session('status')" />

    <div class="auth-heading reveal" style="--delay: 0.1s">
        <h1>Connexion a la plateforme</h1>
        <p>Utilisez votre identifiant institutionnel pour acceder au tableau de bord.</p>
    </div>

    <form class="reveal" style="--delay: 0.18s" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="auth-field">
            <x-input-label class="auth-label" for="email" :value="__('Email')" />
            <x-text-input id="email" class="auth-input block mt-2 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="auth-field">
            <x-input-label class="auth-label" for="password" :value="__('Password')" />

            <x-text-input id="password" class="auth-input block mt-2 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="auth-meta">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="auth-checkbox" name="remember">
                <span class="text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="auth-link text-sm" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="auth-button">
            {{ __('Log in') }}
        </x-primary-button>
    </form>
</x-guest-layout>
