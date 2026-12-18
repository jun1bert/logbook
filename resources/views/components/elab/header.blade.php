@props(['title' => 'Dashboard'])

<header class="elab-header">

    <button
        type="button"
        class="elab-toggle"
        @click="collapsed = !collapsed"
        :aria-expanded="(!collapsed).toString()"
        aria-label="Toggle sidebar"
    >
        <x-elab.icon
            name="chevron-left"
            :size="15"
            x-bind:style="collapsed
                ? 'transform: rotate(180deg)'
                : ''"
        />
    </button>

    <div class="flex items-center gap-3">

        <button
            type="button"
            class="elab-mobile-toggle"
            @click="mobileOpen = !mobileOpen"
            :aria-expanded="mobileOpen.toString()"
            aria-label="Open navigation"
        >
            <x-elab.icon name="menu" />
        </button>

        <h1 class="elab-page-title">
            {{ $title }}
        </h1>

    </div>

    <div class="hidden md:flex items-center gap-2 text-sm text-white/80">

        <x-elab.icon name="calendar" :size="16" />

        {{ now()->format('F d, Y') }}

    </div>

</header>