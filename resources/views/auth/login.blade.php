
<x-guest-layout>

    {{-- Page Heading --}}

    <div class="auth-heading">

        <h1 class="auth-title">
            Admin Sign In
        </h1>

        <p class="auth-description">
            Enter your credentials to access the dashboard.
        </p>

    </div>


    {{-- Session Status --}}

    @if (session('status'))

        <div
            class="auth-alert auth-alert-success"
            role="status"
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >

                <circle cx="12" cy="12" r="10"/>

                <path d="m9 12 2 2 4-4"/>

            </svg>

            <span>
                {{ session('status') }}
            </span>

        </div>

    @endif


    {{-- Authentication Form --}}

    <form
        method="POST"
        action="{{ route('login') }}"
        class="auth-form"

        x-data="{
            showPassword: false,
            submitting: false
        }"

        @submit="
            if (submitting) {
                $event.preventDefault();
            } else {
                submitting = true;
            }
        "

        @pageshow.window="submitting = false"
    >

        @csrf


        {{-- Email Address --}}

        <div class="auth-field">

            <label
                for="email"
                class="auth-label"
            >
                Email address
            </label>

            <div class="auth-input-wrapper">

                <span class="auth-input-icon">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <rect
                            x="3"
                            y="5"
                            width="18"
                            height="14"
                            rx="2"
                        />

                        <path d="m3 7 9 6 9-6"/>

                    </svg>

                </span>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"

                    class="auth-input
                        @error('email') has-error @enderror"

                    placeholder="Enter your email address"

                    autocomplete="username"
                    autocapitalize="none"
                    spellcheck="false"

                    @error('email')
                        aria-invalid="true"
                        aria-describedby="email-error"
                    @enderror

                    required
                    autofocus
                >

            </div>

            @error('email')

                <p
                    id="email-error"
                    class="auth-error"
                    role="alert"
                >
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Password --}}

        <div class="auth-field">

            <label
                for="password"
                class="auth-label"
            >
                Password
            </label>

            <div class="auth-input-wrapper">

                <span class="auth-input-icon">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <rect
                            x="4"
                            y="11"
                            width="16"
                            height="10"
                            rx="2"
                        />

                        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>

                        <circle cx="12" cy="16" r="1"/>

                    </svg>

                </span>

                <input
                    id="password"
                    name="password"

                    type="password"
                    :type="showPassword ? 'text' : 'password'"

                    class="auth-input auth-input-password
                        @error('password') has-error @enderror"

                    placeholder="Enter your password"

                    autocomplete="current-password"

                    @error('password')
                        aria-invalid="true"
                        aria-describedby="password-error"
                    @enderror

                    required
                >


                {{-- Password Visibility Toggle --}}

                <button
                    type="button"
                    class="auth-password-toggle"

                    @click="showPassword = !showPassword"

                    :aria-label="
                        showPassword
                            ? 'Hide password'
                            : 'Show password'
                    "

                    :title="
                        showPassword
                            ? 'Hide password'
                            : 'Show password'
                    "

                    :aria-pressed="showPassword"

                    x-cloak
                >

                    {{-- Eye Icon --}}

                    <svg
                        x-show="!showPassword"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <path
                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"
                        />

                        <circle cx="12" cy="12" r="3"/>

                    </svg>


                    {{-- Eye Off Icon --}}

                    <svg
                        x-show="showPassword"
                        xmlns="http://www.w3.org/2000/svg"
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <path
                            d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                        />

                        <path
                            d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-2 2.8"
                        />

                        <path
                            d="M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 5.8-1.8"
                        />

                        <path d="m3 3 18 18"/>

                    </svg>

                </button>

            </div>

            @error('password')

                <p
                    id="password-error"
                    class="auth-error"
                    role="alert"
                >
                    {{ $message }}
                </p>

            @enderror

        </div>


        {{-- Remember Me and Forgot Password --}}

        <div class="auth-options">

            <label
                for="remember_me"
                class="auth-remember"
            >

                <input
                    id="remember_me"
                    name="remember"
                    type="checkbox"
                    class="auth-checkbox"
                    @checked(old('remember'))
                >

                <span>
                    Remember me
                </span>

            </label>


            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="auth-link"
                >
                    Forgot password?
                </a>

            @endif

        </div>


        {{-- Sign In Button --}}

        <button
            type="submit"
            class="auth-button"
            :disabled="submitting"
            :aria-busy="submitting"
        >

            <span
                class="auth-button-content"
                x-show="!submitting"
            >

                Sign in

                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="18"
                    height="18"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >

                    <path d="M5 12h14"/>

                    <path d="m12 5 7 7-7 7"/>

                </svg>

            </span>


            {{-- Loading State --}}

            <span
                class="auth-button-content"
                x-show="submitting"
                role="status"
                x-cloak
            >

                <span
                    class="auth-spinner"
                    aria-hidden="true"
                ></span>

                Signing in...

            </span>

        </button>

    </form>

</x-guest-layout>
