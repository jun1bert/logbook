
@extends('layouts.admin')

@section('title', 'Locations')

@section('content')

<div class="space-y-4">

    {{-- Page introduction --}}

    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>

            <h2 class="text-xl font-bold tracking-tight">
                Location Management
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Manage logging locations and available services.
            </p>

        </div>

        <a
            href="{{ route('admin.locations.create') }}"
            class="elab-btn elab-btn-primary"
        >
            <span class="text-lg leading-none">+</span>

            Add Location
        </a>

    </div>


    {{-- Success message --}}

    @if (session('success'))

        <div
            class="elab-alert elab-alert-success"
            role="status"
        >
            {{ session('success') }}
        </div>

    @endif


    {{-- Error message --}}

    @if (session('error'))

        <div
            class="elab-alert elab-alert-danger"
            role="alert"
        >
            {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div class="elab-alert elab-alert-danger" role="alert">
            {{ $errors->first() }}
        </div>

    @endif


    {{-- Location statistics --}}

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

        <x-elab.stat-card
            label="Total Locations"
            :value="$stats['total']"
            icon="location"
            color="#0F172A"
        />

        <x-elab.stat-card
            label="Active Locations"
            :value="$stats['active']"
            icon="location"
            color="#19630E"
        />

        <x-elab.stat-card
            label="Inactive Locations"
            :value="$stats['inactive']"
            icon="location"
            color="#64748B"
        />

    </div>


    {{-- Locations table --}}

    <section class="elab-card">

        <div class="mb-5">

            <h2 class="elab-section-title">
                All Locations
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Configure kiosk access and services for each location.
            </p>

        </div>


        {{-- Search and filters --}}

        <form
            method="GET"
            action="{{ route('admin.locations.index') }}"
            class="mb-5 flex flex-wrap items-center gap-2"
        >

            <div class="min-w-[180px] flex-1">

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="elab-input"
                    placeholder="Search locations..."
                    aria-label="Search locations"
                    maxlength="100"
                >

            </div>

            <select
                name="status"
                class="elab-select"
                aria-label="Filter by status"
            >

                <option value="">
                    All Statuses
                </option>

                <option
                    value="active"
                    @selected($status === 'active')
                >
                    Active
                </option>

                <option
                    value="inactive"
                    @selected($status === 'inactive')
                >
                    Inactive
                </option>

            </select>

            <button
                type="submit"
                class="elab-btn elab-btn-primary"
            >
                Filter
            </button>

            @if ($search !== '' || $status !== '')

                <a
                    href="{{ route('admin.locations.index') }}"
                    class="elab-btn elab-btn-secondary"
                >
                    Reset
                </a>

            @endif

        </form>


        {{-- Table --}}

        <div class="elab-table-wrapper">

            <table class="elab-table">

                <thead>

                    <tr>
                        <th>Location</th>
                        <th>Available Services</th>
                        <th>Assigned Users</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($locations as $location)

                        <tr>

                            {{-- Location information --}}

                            <td>

                                <div class="flex items-center gap-3">

                                    <div class="elab-stat-icon">

                                        <x-elab.icon
                                            name="location"
                                            :size="20"
                                        />

                                    </div>

                                    <div>

                                        <p class="font-bold text-slate-900">
                                            {{ $location->name }}
                                        </p>

                                        @if ($location->description)

                                            <p class="mt-1 max-w-[240px] truncate text-xs text-slate-500">

                                                {{ $location->description }}

                                            </p>

                                        @endif

                                        <p class="mt-1 text-xs text-slate-400">

                                            /kiosk/{{ $location->slug }}

                                        </p>

                                    </div>

                                </div>

                            </td>


                            {{-- Available services --}}

                            <td>

                                <div class="flex flex-col items-start gap-1">

                                    @if ($location->allow_computer_usage)

                                        <span class="elab-badge elab-badge-success">
                                            Computer Usage
                                        </span>

                                    @endif

                                    @if ($location->allow_uconnect)

                                        <span class="elab-badge elab-badge-info">
                                            UConnect Assistance
                                        </span>

                                    @endif

                                    @if (
                                        !$location->allow_computer_usage
                                        && !$location->allow_uconnect
                                    )

                                        <span class="elab-badge elab-badge-neutral">
                                            No services
                                        </span>

                                    @endif

                                </div>

                            </td>


                            {{-- Assigned users --}}

                            <td>

                                <span class="font-semibold">

                                    {{ $location->users_count }}

                                </span>

                            </td>


                            {{-- Status --}}

                            <td>

                                @if ($location->is_active)

                                    <span class="elab-badge elab-badge-success">
                                        <span aria-hidden="true">●</span>
                                        Active
                                    </span>

                                @else

                                    <span class="elab-badge elab-badge-neutral">
                                        <span aria-hidden="true">●</span>
                                        Inactive
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}

                            <td>

                                <div class="flex flex-wrap items-center gap-2">

                                    @if ($location->is_active)

                                        <a
                                            href="{{ route('kiosk.index', $location->slug) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="elab-btn elab-btn-secondary"
                                        >
                                            Open Kiosk
                                        </a>

                                    @endif


                                    {{-- Copy kiosk link --}}

                                    <button
                                        type="button"
                                        class="elab-btn elab-btn-secondary"

                                        x-data="{ copied: false }"

                                        data-url="{{ route('kiosk.index', $location->slug) }}"

                                        @click="
                                            try {
                                                await navigator.clipboard.writeText($el.dataset.url);
                                                copied = true;

                                                setTimeout(() => {
                                                    copied = false;
                                                }, 2000);

                                            } catch (error) {

                                                window.prompt(
                                                    'Copy this kiosk URL:',
                                                    $el.dataset.url
                                                );

                                            }
                                        "

                                        x-text="copied ? 'Copied!' : 'Copy URL'"
                                    >
                                        Copy URL
                                    </button>


                                    {{-- Edit --}}

                                    <a
                                        href="{{ route('admin.locations.edit', $location) }}"
                                        class="elab-btn elab-btn-secondary"
                                    >
                                        Edit
                                    </a>


                                    {{-- Change status --}}

                                    <form
                                        method="POST"
                                        action="{{ route('admin.locations.status', $location) }}"

                                        x-data

                                        @submit="
                                            if (!window.confirm(
                                                $el.dataset.confirm
                                            )) {
                                                $event.preventDefault();
                                            }
                                        "

                                        data-confirm="{{ $location->is_active
                                            ? 'Deactivate this location? Its public kiosk will become unavailable.'
                                            : 'Activate this location?' }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="is_active"
                                            value="{{ $location->is_active ? 0 : 1 }}"
                                        >

                                        <button
                                            type="submit"
                                            class="elab-btn {{ $location->is_active
                                                ? 'elab-btn-secondary'
                                                : 'elab-btn-primary' }}"
                                        >

                                            {{ $location->is_active
                                                ? 'Deactivate'
                                                : 'Activate' }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="elab-empty-state">

                                    <div class="elab-empty-icon">

                                        <x-elab.icon
                                            name="location"
                                            :size="26"
                                        />

                                    </div>

                                    <p class="font-semibold text-slate-700">
                                        No locations found
                                    </p>

                                    <p class="mt-1 text-sm">
                                        Try changing your filters or add a new location.
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        <div class="mt-4 border-t border-slate-100 pt-4">

            @if ($locations->hasPages())

                {{ $locations->links() }}

            @else

                <p class="text-xs text-slate-500">

                    Showing {{ $locations->count() }}
                    of {{ $locations->total() }} locations

                </p>

            @endif

        </div>

    </section>

</div>

@endsection
