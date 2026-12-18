@props(['name', 'size' => 20])

<svg
    xmlns="http://www.w3.org/2000/svg"
    width="{{ $size }}"
    height="{{ $size }}"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.8"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    {{ $attributes }}
>
    @switch($name)
        @case('dashboard')
            <path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <path d="M9 21v-8h6v8"/>
            @break

        @case('monitor')
            <rect x="2" y="3" width="20" height="14" rx="2"/>
            <path d="M12 17v4M8 21h8"/>
            @break

        @case('book')
            <path d="M4 19V5a2 2 0 0 1 2-2h14v18H6a2 2 0 0 1-2-2z"/>
            <path d="M4 19a2 2 0 0 1 2-2h14M8 7h8M8 11h6"/>
            @break

        @case('server')
            <rect x="3" y="3" width="18" height="5" rx="2.5"/>
            <rect x="3" y="9.5" width="18" height="5" rx="2.5"/>
            <rect x="3" y="16" width="18" height="5" rx="2.5"/>
            <path d="M6 5.5h2m-2 6.5h2m-2 6.5h2m9-13h.01m-.01 6.5h.01m-.01 6.5h.01"/>
            @break

        @case('headset')
            <path d="M3 14v-3a9 9 0 0 1 18 0v3"/>
            <rect x="3" y="12" width="4" height="7" rx="2"/>
            <rect x="17" y="12" width="4" height="7" rx="2"/>
            <path d="M17 19c0 2-2 3-5 3"/>
            @break

        @case('chart')
            <path d="M3 3v18h18M8 16v-3M13 16V8M18 16V5"/>
            @break

        @case('location')
            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/>
            <circle cx="12" cy="10" r="2.5"/>
            @break

        @case('users')
            <circle cx="9" cy="7" r="3"/>
            <path d="M3 21v-3a6 6 0 0 1 12 0v3M16 4a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5v2"/>
            @break

        @case('list')
            <path d="M9 6h12M9 12h12M9 18h12"/>
            <path d="M3 6h1M3 12h1M3 18h1"/>
            @break

        @case('settings')
            <circle cx="12" cy="12" r="3"/>
            <path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M5 19l2-2M17 7l2-2"/>
            <circle cx="12" cy="12" r="7"/>
            @break

        @case('profile')
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            @break

        @case('logout')
            <path d="M10 17l5-5-5-5M15 12H3M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            @break

        @case('chevron-left')
            <path d="m15 18-6-6 6-6"/>
            @break

        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break

        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="2"/>
            <path d="M16 3v4M8 3v4M3 10h18"/>
            @break

        @case('history')
            <path d="M3 12a9 9 0 1 1 3 7M3 4v8h8M12 7v5l3 2"/>
            @break


        @case('scan')
    <path d="M4 8V5a1 1 0 0 1 1-1h3"/>
    <path d="M16 4h3a1 1 0 0 1 1 1v3"/>
    <path d="M20 16v3a1 1 0 0 1-1 1h-3"/>
    <path d="M8 20H5a1 1 0 0 1-1-1v-3"/>
    <rect x="7" y="8" width="10" height="8" rx="1"/>
    <path d="M10 11h4M10 14h3"/>
    @break

@case('arrow-right')
    <path d="M5 12h14M12 5l7 7-7 7"/>
    @break

@case('check-circle')
    <circle cx="12" cy="12" r="9"/>
    <path d="m8 12 3 3 5-6"/>
    @break

    @case('map-pin')
    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
    <circle cx="12" cy="10" r="3"/>
    @break

        @default
            <circle cx="12" cy="12" r="9"/>
    @endswitch
</svg>
