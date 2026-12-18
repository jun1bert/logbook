<section class="elab-card">
    <header>
        <h2 class="elab-section-title">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="elab-form-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="elab-input" value="{{ old('name', $user->name) }}" required autocomplete="name">
            @error('name')
                <p class="elab-form-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="elab-form-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="elab-input" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <p class="elab-form-error">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button type="submit" form="send-verification" class="font-semibold text-green-800 underline">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="elab-btn elab-btn-primary">{{ __('Save profile') }}</button>

            @if (session('status') === 'profile-updated')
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
