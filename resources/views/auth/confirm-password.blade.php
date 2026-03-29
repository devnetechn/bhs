<x-guest-layout>
    <h4 class="text-center mb-3 fw-semibold">{{ __('Confirm Password') }}</h4>

    <p class="text-muted small mb-4">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password"
                   required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary w-100">
                {{ __('Confirm') }}
            </button>
        </div>
    </form>
</x-guest-layout>
