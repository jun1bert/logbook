
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta
        name="theme-color"
        content="#0D300A"
    >

    <title>NVSU eLab | Administrative Portal</title>

    {{-- Favicon --}}

    <link
        rel="icon"
        type="image/png"
        href="{{ asset('images/mis-logo.png') }}"
    >

    {{-- Styles and Scripts --}}

    @vite([
        'resources/css/app.css',
        'resources/css/auth.css',
        'resources/js/app.js'
    ])

</head>

<body class="elab-auth">

    <main class="auth-shell">

        <div class="auth-container">

            <div class="auth-card">

                {{-- Institutional Branding --}}

                <header class="auth-brand">

                    <div class="auth-brand-logo">

                        <img
                            src="{{ asset('images/mis-logo.png') }}"
                            alt="NVSU Management Information Systems"
                            draggable="false"
                        >

                    </div>

                    <div class="auth-brand-name">
                        NVSU eLab
                    </div>

                    <p class="auth-brand-subtitle">
                        Electronic Logbook System
                    </p>

                </header>


                {{-- Authentication Content --}}

                {{ $slot }}


                {{-- Authorized Personnel Notice --}}

                <div class="auth-security">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <path
                            d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"
                        />

                        <path d="m9 12 2 2 4-4"/>

                    </svg>

                    <span>
                        Authorized personnel only
                    </span>

                </div>

            </div>


            {{-- Footer --}}

            <footer class="auth-footer">

                <p>
                    &copy; {{ now()->year }}
                    Nueva Vizcaya State University
                </p>

                <p class="auth-footer-office">
                    Management Information Systems
                </p>

            </footer>

        </div>

    </main>

</body>

</html>
