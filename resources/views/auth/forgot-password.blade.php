<x-guest-layout>
    <x-auth-session-status :status="session('status')" />

    <div class="mb-4 text-muted">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.') }}
    </div>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-100">
            {{ __('Email Password Reset Link') }}
        </x-primary-button>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}" class="small text-decoration-none">
                {{ __('Back to login') }}
            </a>
        </div>
    </form>
</x-guest-layout>
