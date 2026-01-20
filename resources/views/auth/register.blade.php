<x-guest-layout>
    <div class="auth-heading reveal" style="--delay: 0.1s">
        <h1>Creer un compte</h1>
        <p>Renseignez vos informations pour acceder au tableau de bord.</p>
    </div>

    <form class="reveal" style="--delay: 0.18s" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <x-input-label class="auth-label" for="name" :value="__('Nom complet')" />
            <x-text-input id="name" class="auth-input block mt-2 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="auth-field">
            <x-input-label class="auth-label" for="email" :value="__('Email')" />
            <x-text-input id="email" class="auth-input block mt-2 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="auth-field">
            <x-input-label class="auth-label" for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="auth-input block mt-2 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="auth-field">
            <x-input-label class="auth-label" for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <x-text-input id="password_confirmation" class="auth-input block mt-2 w-full"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="auth-button">
            {{ __('S\'inscrire') }}
        </x-primary-button>
    </form>
</x-guest-layout>
