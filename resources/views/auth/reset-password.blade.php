<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/" class="text-decoration-none">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                <div class="mt-3 h4 text-dark mb-1">{{ __('ui.board_vault_admin') }}</div>
                <div class="text-secondary small">{{ __('Reset Password') }}</div>
            </a>
        </x-slot>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div class="mb-3">
                <x-label for="email" :value="__('Email')" />
                <x-input id="email" type="email" name="email" :value="old('email', $request->email)" required autofocus />
            </div>

            <div class="mb-3">
                <x-label for="password" :value="__('Password')" />
                <x-input id="password" type="password" name="password" required />
            </div>

            <div class="mb-4">
                <x-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-input id="password_confirmation" type="password" name="password_confirmation" required />
            </div>

            <div class="d-grid">
                <x-button>{{ __('Reset Password') }}</x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
