<x-guest-layout>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Full Name -->
        <div class="mb-3">
            <x-input-label for="name" value="Full Name" />
            <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div class="mb-3">
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" required />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <x-input-label for="password_confirmation" value="Confirm Password" />
            <x-text-input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <div class="mb-3 text-end">
            <a href="{{ route('login') }}" class="text-decoration-none small">
                Already registered?
            </a>
        </div>

        <x-primary-button class="w-100">
            Register
        </x-primary-button>
    </form>
</x-guest-layout>
