<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/" class="text-decoration-none">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                <div class="mt-3 h4 text-dark mb-1">{{ __('ui.board_vault_admin') }}</div>
                <div class="text-secondary small">{{ __('Confirm') }}</div>
            </a>
        </x-slot>

        <div class="mb-4 text-secondary small">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </div>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <!-- Password -->
            <div class="mb-4">
                <x-label for="password" :value="__('Password')" />
                <x-input id="password" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="d-grid">
                <x-button>{{ __('Confirm') }}</x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout>
