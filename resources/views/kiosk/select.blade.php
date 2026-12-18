<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="{{ asset('images/mis-logo.png') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0D300A">
    <title>Select a Kiosk | NVSU eLab</title>
    @vite(['resources/css/kiosk.css', 'resources/js/kiosk.js'])
</head>
<body class="elab-kiosk">
    <div class="kiosk-shell kiosk-selection" x-data="kioskClock">
        <header class="kiosk-header">
            <div class="kiosk-brand">
                <div class="kiosk-brand-logo">
                    <img src="{{ asset('images/mis-logo.png') }}" alt="NVSU MIS Logo">
                </div>
                <div>
                    <div class="kiosk-brand-name">NVSU eLab</div>
                    <div class="kiosk-brand-subtitle">Electronic Logbook</div>
                </div>
            </div>
            <div class="kiosk-picker-clock" x-cloak>
                <x-elab.icon name="history" :size="21" />
                <span><span x-text="date"></span> <strong x-text="clock"></strong></span>
            </div>
        </header>

        <main class="kiosk-picker-main">
            <img class="kiosk-picker-background" src="{{ asset('images/newadminnvsu.jpg') }}" alt="">
            <section class="kiosk-picker" aria-labelledby="kiosk-picker-title">
                <div class="kiosk-picker-heading-icon">
                    <x-elab.icon name="monitor" :size="46" />
                </div>
                <h1 id="kiosk-picker-title" class="kiosk-title">Select a kiosk</h1>
                <p class="kiosk-description">Choose your location to open its electronic logbook.</p>

                @if ($locations->isEmpty())
                    <p class="kiosk-picker-empty">No kiosks are currently available.</p>
                @else
                    <ul class="kiosk-picker-list">
                        @foreach ($locations as $location)
                            <li>
                                <a class="kiosk-picker-link" href="{{ route('kiosk.index', ['slug' => $location->slug]) }}" aria-labelledby="kiosk-location-{{ $loop->index }} kiosk-action-{{ $loop->index }}">
                                    <span class="kiosk-picker-card-art">
                                        <x-elab.icon :name="$location->allow_computer_usage ? 'monitor' : 'server'" :size="104" />
                                    </span>
                                    <span class="kiosk-picker-card-body">
                                        <strong id="kiosk-location-{{ $loop->index }}">{{ $location->name }}</strong>
                                        @if ($location->description)
                                            <small>{{ $location->description }}</small>
                                        @endif
                                        <span id="kiosk-action-{{ $loop->index }}" class="kiosk-picker-action">
                                            Open Logbook
                                            <x-elab.icon name="arrow-right" :size="22" />
                                        </span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </main>

        <footer class="kiosk-footer">
            <div>&copy; {{ now()->year }} Nueva Vizcaya State University</div>
        </footer>
    </div>
</body>
</html>
