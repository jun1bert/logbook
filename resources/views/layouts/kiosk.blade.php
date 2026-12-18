
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="{{ asset('images/mis-logo.png') }}">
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

    <title>NVSU eLab | {{ $location->name }}</title>

    @vite([
        'resources/css/app.css',
        'resources/css/kiosk.css',
        'resources/js/kiosk.js'
    ])
</head>

<body class="elab-kiosk">

    
    <div class="kiosk-shell" x-data="kioskClock" @visit-step="visitStep = $event.detail.step">


        {{-- Header --}}

        <header class="kiosk-header">

            <div class="kiosk-brand">

    <div class="kiosk-brand-logo">
        <img
            src="{{ asset('images/mis-logo.png') }}"
            alt="NVSU MIS Logo"
            draggable="false"
        >
    </div>

    <div class="kiosk-brand-text">

        <div class="kiosk-brand-name">
            NVSU eLab
        </div>

        <div class="kiosk-brand-subtitle">
            Electronic Logbook
        </div>

    </div>

</div>

            <div class="kiosk-header-right">

                <div class="kiosk-location">

                    <x-elab.icon
                        name="map-pin"
                        :size="14"
                    />

                    {{ $location->name }}

                </div>

                <div
                    class="kiosk-clock"
                    x-text="clock"
                ></div>

                <div
                    class="kiosk-date"
                    x-text="date"
                ></div>

            </div>

        </header>


        {{-- Main Workspace --}}

        <main class="kiosk-main">

            <div class="kiosk-workspace">

                {{-- Institutional Information Panel --}}

                <aside class="kiosk-information">

                    <div class="kiosk-university">
                        Nueva Vizcaya State University
                    </div>


                    {{-- Embedded Illustration --}}

                    <div
                        class="kiosk-illustration"
                        aria-hidden="true"
                    >

                        <svg
                            viewBox="0 0 320 210"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                        >

                            <circle
                                cx="160"
                                cy="100"
                                r="94"
                                fill="white"
                                fill-opacity=".035"
                            />

                            <circle
                                cx="160"
                                cy="100"
                                r="77"
                                stroke="white"
                                stroke-opacity=".12"
                            />

                            <circle
                                cx="160"
                                cy="100"
                                r="60"
                                fill="#19630E"
                                fill-opacity=".65"
                            />

                            {{-- Monitor --}}

                            <rect
                                x="54"
                                y="30"
                                width="212"
                                height="132"
                                rx="12"
                                fill="#174812"
                                stroke="#8CB985"
                                stroke-width="2"
                            />

                            <rect
                                x="66"
                                y="42"
                                width="188"
                                height="105"
                                rx="5"
                                fill="#19630E"
                            />

                            <circle
                                cx="160"
                                cy="154"
                                r="2.5"
                                fill="#A4C4A1"
                            />

                            <path
                                d="M139 162V181H181V162"
                                stroke="#8CB985"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M119 183H201"
                                stroke="#8CB985"
                                stroke-width="4"
                                stroke-linecap="round"
                            />

                            {{-- Student ID Card --}}

                            <g transform="rotate(-10 155 98)">

                                <rect
                                    x="105"
                                    y="63"
                                    width="100"
                                    height="66"
                                    rx="8"
                                    fill="#0D300A"
                                    fill-opacity=".25"
                                    transform="translate(4 5)"
                                />

                                <rect
                                    x="105"
                                    y="63"
                                    width="100"
                                    height="66"
                                    rx="8"
                                    fill="#FFDE21"
                                />

                                <rect
                                    x="115"
                                    y="74"
                                    width="29"
                                    height="35"
                                    rx="4"
                                    fill="#0D300A"
                                    fill-opacity=".12"
                                />

                                <circle
                                    cx="129.5"
                                    cy="85"
                                    r="7"
                                    fill="#0D300A"
                                />

                                <path
                                    d="M118 105Q129.5 86 141 105"
                                    fill="#0D300A"
                                />

                                <path
                                    d="M153 78H193
                                       M153 88H184
                                       M153 98H190"
                                    stroke="#0D300A"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />

                                <path
                                    d="M116 118H194"
                                    stroke="#0D300A"
                                    stroke-opacity=".3"
                                    stroke-width="2"
                                />

                            </g>

                            {{-- Contactless Signal --}}

                            <path
                                d="M218 78Q234 95 218 112"
                                stroke="#FFDE21"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                            <path
                                d="M229 68Q254 95 229 122"
                                stroke="#FFDE21"
                                stroke-width="3"
                                stroke-linecap="round"
                            />

                            {{-- Decorative Elements --}}

                            <circle
                                cx="42"
                                cy="71"
                                r="3"
                                fill="#FFDE21"
                                fill-opacity=".7"
                            />

                            <circle
                                cx="280"
                                cy="139"
                                r="4"
                                fill="#FFDE21"
                                fill-opacity=".5"
                            />

                            <path
                                d="M274 38V50M268 44H280"
                                stroke="#A4C4A1"
                                stroke-width="2"
                                stroke-linecap="round"
                            />

                        </svg>

                    </div>


                    <h2 class="kiosk-information-title">
                        Your visit starts here.
                    </h2>

                    <p class="kiosk-information-description">
                        Access university services through the electronic logbook.
                    </p>

                    <div class="kiosk-instructions">
                        <div class="kiosk-instruction" :class="{ current: visitStep === 1 }" :aria-current="visitStep === 1 ? 'step' : null">
                            <div class="kiosk-instruction-number">01</div>
                            <div>
                                <div class="kiosk-instruction-title">Enter your student ID</div>
                                <div class="kiosk-instruction-description">Provide your student ID number.</div>
                            </div>
                        </div>

                        <div class="kiosk-instruction" :class="{ current: visitStep === 2 }" :aria-current="visitStep === 2 ? 'step' : null">
                            <div class="kiosk-instruction-number">02</div>
                            <div>
                                <div class="kiosk-instruction-title">Select your purpose</div>
                                <div class="kiosk-instruction-description">Choose the service you need after verification.</div>
                            </div>
                        </div>

                        <div class="kiosk-instruction" :class="{ current: visitStep === 3 }" :aria-current="visitStep === 3 ? 'step' : null">
                            <div class="kiosk-instruction-number">03</div>
                            <div>
                                <div class="kiosk-instruction-title">Complete your visit log</div>
                                <div class="kiosk-instruction-description">Confirm your visit details.</div>
                            </div>
                        </div>
                    </div>

                </aside>


                {{-- Dynamic Interaction Panel --}}

                <div class="kiosk-interaction">

                    @yield('content')

                </div>

            </div>

        </main>


        {{-- Footer --}}

        <footer class="kiosk-footer">

            <div>
                &copy; {{ now()->year }}
                Nueva Vizcaya State University
            </div>

            <div>
                Developed by
                <strong>
                    Management Information Systems
                </strong>
            </div>

        </footer>

    </div>

</body>

</html>
