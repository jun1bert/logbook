@props([
    'label',
    'icon',
    'route' => null,
])

@php
    $available = $route && \Illuminate\Support\Facades\Route::has($route);
    $active = $available && request()->routeIs($route);
@endphp

@if ($available)
    <a
        href="{{ route($route) }}"
        class="elab-nav-item {{ $active ? 'active' : '' }}"
        title="{{ $label }}"
        @if ($active) aria-current="page" @endif
    >
        <x-elab.icon :name="$icon" />

        <span class="elab-nav-text">
            {{ $label }}
        </span>
    </a>
@endif
