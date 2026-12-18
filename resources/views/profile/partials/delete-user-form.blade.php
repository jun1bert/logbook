<section class="elab-card space-y-4">
    <header>
        <h2 class="elab-section-title">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            {{ __('Permanently delete your eLab account.') }}
        </p>
    </header>

    <button
        type="button"
        class="elab-btn elab-btn-danger"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Delete Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="elab-section-title">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                {{ __('Enter your current password to confirm account deletion.') }}
            </p>

            <div class="mt-6">
                <label for="delete_account_password" class="elab-form-label">{{ __('Current Password') }}</label>

                <input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    class="elab-input"
                    autocomplete="current-password"
                    required
                >

                @error('password', 'userDeletion')
                    <p class="elab-form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <button type="button" class="elab-btn elab-btn-secondary" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </button>

                <button type="submit" class="elab-btn elab-btn-danger">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
