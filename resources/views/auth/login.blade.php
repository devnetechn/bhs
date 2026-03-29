<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-3" :status="session('status')" />

    <h4 class="text-center mb-4 fw-semibold">{{ __('Sign In') }}</h4>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password"
                   required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">{{ __('Remember me') }}</label>
        </div>

        <!-- Forgot Password Link -->
        <div class="mb-3 text-end">
            @if (Route::has('password.request'))
                <a class="text-decoration-none small" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary w-100">
                {{ __('Log in') }}
            </button>
        </div>
    </form>

    <!-- Register Link -->
    <div class="text-center mt-3">
        <span class="small text-muted">{{ __("Don't have an account?") }}</span>
        <a class="small text-decoration-none" href="{{ route('register') }}">{{ __('Register') }}</a>
    </div>
</x-guest-layout>
