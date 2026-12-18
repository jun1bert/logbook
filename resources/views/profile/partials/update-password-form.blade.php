<section class="elab-card">
    <header>
        <h2 class="elab-section-title">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="elab-form-label">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="elab-input" autocomplete="current-password" required>
            @error('current_password', 'updatePassword')
                <p class="elab-form-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="elab-form-label">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="elab-input" autocomplete="new-password" required>
            @error('password', 'updatePassword')
                <p class="elab-form-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="elab-form-label">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="elab-input" autocomplete="new-password" required>
            @error('password_confirmation', 'updatePassword')
                <p class="elab-form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="elab-btn elab-btn-primary">{{ __('Update password') }}</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-800"
                    role="status"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
