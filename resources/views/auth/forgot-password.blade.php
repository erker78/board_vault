<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/" class="text-decoration-none">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                <div class="mt-3 h4 text-dark mb-1">{{ __('ui.board_vault_admin') }}</div>
                <div class="text-secondary small">{{ __('Forgot your password?') }}</div>
            </a>
        </x-slot>

        <div class="mb-4 text-secondary small">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <x-label for="email" :value="__('Email')" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="d-grid">
                <x-button>{{ __('Email Password Reset Link') }}</x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
