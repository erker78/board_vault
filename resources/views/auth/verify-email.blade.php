<x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/" class="text-decoration-none">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                <div class="mt-3 h4 text-dark mb-1">{{ __('ui.board_vault_admin') }}</div>
                <div class="text-secondary small">{{ __('Verify Email Address') }}</div>
            </a>
        </x-slot>

        <div class="mb-4 text-secondary small">
            {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="d-grid gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div class="d-grid">
                    <x-button>{{ __('Resend Verification Email') }}</x-button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-outline-secondary w-100">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </x-auth-card>
</x-guest-layout>
