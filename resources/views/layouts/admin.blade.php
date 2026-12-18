<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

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

    <title>
        @yield('title', 'Dashboard') | {{ config('app.name') }}
    </title>

    @vite([
    'resources/css/app.css',
    'resources/css/admin.css',
    'resources/js/app.js'
])

    @stack('styles')

</head>

<body class="elab-admin">

    <div
        class="elab-shell"
        x-data="{
            collapsed: false,
            mobileOpen: false
        }"
        :class="{
            'sidebar-collapsed': collapsed,
            'mobile-open': mobileOpen
        }"
        @keydown.escape.window="mobileOpen = false"
    >

        {{-- Mobile overlay --}}
        <div
            class="elab-mobile-overlay"
            x-show="mobileOpen"
            x-cloak
            @click="mobileOpen = false"
        ></div>

        {{-- Sidebar --}}
        <x-elab.sidebar />

        {{-- Main content --}}
        <div class="elab-main">

            <x-elab.header
                :title="trim($__env->yieldContent('title', 'Dashboard'))"
            />

            <main class="elab-content">

                @yield('content')

            </main>

            <x-elab.footer />

        </div>

    </div>

    @stack('scripts')

</body>

</html>
