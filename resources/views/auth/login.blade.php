<x-guest-layout>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <x-input-label for="email" value="Email address" />
            <x-text-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" name="password" type="password" required />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me"
                {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember_me">
                Remember me
            </label>
        </div>

        <!-- Actions -->
        <div class="mb-3 text-end">
            @if (Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                    Forgot your password?
                </a>
            @endif
        </div>

        <x-primary-button class="w-100">
            Log in
        </x-primary-button>

        <div class="mb-3 mt-3 text-center">
            <a href="{{ route('register') }}" class="text-decoration-none small">
                Don't have an account? Register
            </a>
        </div>
    </form>
</x-guest-layout>
