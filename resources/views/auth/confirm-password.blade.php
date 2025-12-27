<x-guest-layout>

    <x-auth-session-status :status="session('status')" />

    <div class="mb-4 text-muted">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autofocus />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <x-primary-button class="w-100">
            {{ __('Confirm') }}
        </x-primary-button>
    </form>
</x-guest-layout>
