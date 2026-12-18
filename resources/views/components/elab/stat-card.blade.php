@props([
    'label',
    'value' => 0,
    'icon' => 'dashboard',
    'color' => '#0F172A',
])

<div class="elab-card elab-stat-card">

    <div>

        <div
            class="elab-stat-value"
            style="color: {{ $color }}"
        >
            {{ number_format($value) }}
        </div>

        <div class="elab-stat-label">
            {{ $label }}
        </div>

    </div>

    <div class="elab-stat-icon">

        <x-elab.icon
            :name="$icon"
            :size="21"
        />

    </div>

</div>