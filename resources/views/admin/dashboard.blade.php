@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .visit-date-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 8px;
        }

        .visit-date-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 160px));
            gap: 8px;
            max-width: 100%;
        }

        .visit-date-filter input[type="date"] {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            height: 42px;
            padding-right: 12px;
        }

        .visit-date-filter .elab-btn {
            height: 42px;
        }

        @media (max-width: 420px) {
            .visit-date-fields {
                grid-template-columns: minmax(0, 1fr);
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')

    <div class="space-y-4">

        {{-- Dashboard introduction --}}
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <h2 class="text-xl font-bold tracking-tight">
                    Logbook Overview
                </h2>

            </div>

            @if (auth()->user()->isSuperAdmin())

                <form
                    method="GET"
                    action="{{ route('admin.dashboard') }}"
                >
                    <input type="hidden" name="visit_from" value="{{ $visitFrom }}">
                    <input type="hidden" name="visit_to" value="{{ $visitTo }}">
                    <select
                        name="location"
                        class="elab-select"
                        aria-label="Filter by location"
                        onchange="this.form.submit()"
                    >

                        <option value="">
                            All Locations
                        </option>

                        @foreach ($locations as $location)

                            <option
                                value="{{ $location->id }}"
                                @selected(
                                    (string) $selectedLocation
                                    === (string) $location->id
                                )
                            >
                                {{ $location->name }}
                            </option>

                        @endforeach

                    </select>
                </form>

            @else

                <div class="elab-select">
                    {{ auth()->user()->location->name }}
                </div>

            @endif

        </div>

        {{-- Location summary --}}
        <section class="elab-card">

            <div class="mb-4">

                <h2 class="elab-section-title">
                    Location Overview
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Active kiosk locations and their configured services.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">

                @forelse ($locations as $location)

                    @php
                        $canFilterLocations = auth()->user()->isSuperAdmin();
                        $cardTag = $canFilterLocations ? 'a' : 'div';
                        $isSelected = $canFilterLocations && (int) $selectedLocation === $location->id;
                    @endphp

                    <{{ $cardTag }}
                        @class([
                            'block rounded-xl border bg-white p-4',
                            'border-green-700 ring-1 ring-green-700' => $isSelected,
                            'border-slate-200' => ! $isSelected,
                            'hover:border-green-700 focus-visible:ring-2 focus-visible:ring-green-700' => $canFilterLocations,
                        ])
                        @if ($canFilterLocations)
                            href="{{ route('admin.dashboard', [
                                'location' => $location->id,
                                'visit_from' => $visitFrom,
                                'visit_to' => $visitTo,
                            ]) }}#visit-concerns-title"
                            @if ($isSelected) aria-current="true" @endif
                        @endif
                    >

                        <div class="flex items-center justify-between">

                            <div class="flex items-center gap-3">

                                <div class="elab-stat-icon">
                                    <x-elab.icon name="location" />
                                </div>

                                <div>

                                    <h3 @class(['font-bold', 'underline decoration-green-700 underline-offset-2' => $canFilterLocations])>
                                        {{ $location->name }}
                                    </h3>

                                    <p class="text-xs text-slate-500">
                                        Logging Location
                                    </p>

                                </div>

                            </div>

                            <span class="text-xs font-semibold text-green-700">
                                Active
                            </span>

                        </div>

                        <div class="mt-4 space-y-2 border-t border-slate-100 pt-3">

                            <div class="flex justify-between text-sm">

                                <span class="text-slate-500">
                                    Computer Usage
                                </span>

                                <span class="font-semibold">
                                    {{ $location->allow_computer_usage ? 'Enabled' : 'Disabled' }}
                                </span>

                            </div>

                            <div class="flex justify-between text-sm">

                                <span class="text-slate-500">
                                    UConnect Assistance
                                </span>

                                <span class="font-semibold">
                                    {{ $location->allow_uconnect ? 'Enabled' : 'Disabled' }}
                                </span>

                            </div>

                        </div>

                    </{{ $cardTag }}>

                @empty

                    <p class="text-sm text-slate-500">
                        No active locations available.
                    </p>

                @endforelse

            </div>

        </section>

        <section class="elab-card space-y-4" aria-labelledby="visit-concerns-title">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <h2 id="visit-concerns-title" class="elab-section-title">Visit Concerns Summary</h2>

                <form method="GET" action="{{ route('admin.dashboard') }}#visit-concerns-title" class="visit-date-filter">
                    @if ($selectedLocation !== null)
                        <input type="hidden" name="location" value="{{ $selectedLocation }}">
                    @endif

                    <div class="visit-date-fields">
                        <label class="grid gap-1 text-sm">
                            Start date
                            <input type="date" name="visit_from" value="{{ old('visit_from', $visitFrom) }}" class="elab-select">
                            @error('visit_from')
                                <span class="text-red-700">{{ $message }}</span>
                            @enderror
                        </label>
                        <label class="grid gap-1 text-sm">
                            End date
                            <input
                                type="date"
                                name="visit_to"
                                value="{{ old('visit_to', $visitTo) }}"
                                class="elab-select"
                                onchange="this.form.requestSubmit()"
                            >
                            @error('visit_to')
                                <span class="text-red-700">{{ $message }}</span>
                            @enderror
                        </label>
                    </div>
                    <a class="elab-btn elab-btn-secondary" href="{{ route('admin.dashboard', [
                        'location' => $selectedLocation,
                    ]) }}#visit-concerns-title">Clear dates</a>
                </form>
            </div>

            <div class="grid gap-6 border-t border-slate-200 pt-4 lg:grid-cols-2">
                @include('admin.visit-concerns-pie', [
                    'title' => 'Visits by purpose',
                    'concernTotals' => $purposeTotals,
                    'emptyMessage' => 'No visits to chart for this selection.',
                ])
                @include('admin.visit-concerns-pie', [
                    'title' => 'UConnect concern types',
                    'concernTotals' => $uconnectTotals,
                    'emptyMessage' => 'No UConnect concerns for this selection.',
                ])
            </div>
        </section>

        <section class="elab-card space-y-4" aria-labelledby="visit-logs-title" x-data="visitLogDetails">
            <h2 id="visit-logs-title" class="elab-section-title">Visit Logs</h2>

            <div class="elab-table-wrapper">
                <table class="elab-table">
                    <thead>
                        <tr>
                            <th scope="col">Date and time</th>
                            <th scope="col">Student ID</th>
                            <th scope="col">Location</th>
                            <th scope="col">Purpose</th>
                            <th scope="col">Concern</th>
                            <th scope="col">Details</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visitLogs as $visit)
                            <tr class="cursor-pointer hover:bg-slate-50" data-details-url="{{ route('admin.visits.show', $visit->id) }}" @click="openVisit($el.dataset.detailsUrl)">
                                <td class="whitespace-nowrap">
                                    <time datetime="{{ str_replace(' ', 'T', $visit->visited_at) }}">
                                        {{ \Illuminate\Support\Carbon::parse($visit->visited_at)->format('M j, Y g:i A') }}
                                    </time>
                                </td>
                                <td class="whitespace-nowrap">{{ $visit->id_number ?? '—' }}</td>
                                <td>{{ $visit->location }}</td>
                                <td>{{ $visit->concern === null ? 'eLab usage' : 'UConnect assistance' }}</td>
                                <td>{{ $visit->concern ?? '—' }}</td>
                                <td class="break-words">{{ $visit->details ?? '—' }}</td>
                                <td>
                                    <button type="button" class="elab-btn elab-btn-secondary" aria-haspopup="dialog">
                                        View details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-slate-500">No visits found for this selection.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $visitLogs->links() }}

            <x-modal name="visit-details" maxWidth="lg" focusable>
                <div class="space-y-5 p-6" role="dialog" aria-modal="true" aria-labelledby="visit-details-title">
                    <div class="flex items-center justify-between gap-3">
                        <h2 id="visit-details-title" class="elab-section-title">Visit Details</h2>
                        <button type="button" class="elab-btn elab-btn-secondary" @click="$dispatch('close-modal', 'visit-details')">Close</button>
                    </div>

                    <p class="text-sm text-slate-500" role="status" x-show="loading">Loading visit details…</p>
                    <p class="text-sm text-red-700" role="alert" x-show="error" x-text="error"></p>

                    <template x-if="visit">
                        <div class="space-y-4">
                            <dl class="grid grid-cols-1 gap-3 rounded-lg bg-slate-50 p-4 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-slate-500">Student ID</dt>
                                    <dd class="font-medium" x-text="visit.id_number || '—'"></dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Name</dt>
                                    <dd class="font-medium" x-text="student?.name || '—'"></dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">College</dt>
                                    <dd class="font-medium" x-text="student?.college || '—'"></dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Course</dt>
                                    <dd class="font-medium" x-text="student?.course || '—'"></dd>
                                </div>
                            </dl>
                            <p class="text-sm text-slate-500" x-show="studentMessage" x-text="studentMessage"></p>

                            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-slate-500">Date and time</dt>
                                    <dd x-text="visit.visited_at"></dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Location</dt>
                                    <dd x-text="visit.location"></dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Purpose</dt>
                                    <dd x-text="visit.concern === null ? 'eLab usage' : 'UConnect assistance'"></dd>
                                </div>
                                <div x-show="visit.concern !== null">
                                    <dt class="text-slate-500">Concern</dt>
                                    <dd x-text="visit.concern"></dd>
                                </div>
                                <div class="sm:col-span-2" x-show="visit.details">
                                    <dt class="text-slate-500">Details</dt>
                                    <dd class="whitespace-pre-wrap break-words" x-text="visit.details"></dd>
                                </div>
                            </dl>
                        </div>
                    </template>
                </div>
            </x-modal>
        </section>
    </div>

@endsection
