
@extends('layouts.admin')

@section('title', 'Concern Categories')

@section('content')

<div class="space-y-4">

    {{-- Page heading --}}

    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h2 class="text-xl font-bold tracking-tight">
                Concern Category Management
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Manage available UConnect assistance concerns.
            </p>
        </div>

        <a href="{{ route('admin.concerns.create') }}"
           class="elab-btn elab-btn-primary">

            <x-elab.icon name="plus" :size="18" />

            Add Category

        </a>

    </div>


    {{-- Notifications --}}

    @if (session('success'))
        <div class="elab-alert elab-alert-success"
             role="status">

            {{ session('success') }}

        </div>
    @endif

    @if (session('error'))
        <div class="elab-alert elab-alert-danger"
             role="alert">

            {{ session('error') }}

        </div>
    @endif

    @if ($errors->any())
        <div class="elab-alert elab-alert-danger"
             role="alert">

            {{ $errors->first() }}

        </div>
    @endif


    {{-- Statistics --}}

    <div class="elab-stat-grid">

        <x-elab.stat-card
            label="Total Categories"
            :value="$stats['total']"
            icon="list"
            color="#19630E"
        />

        <x-elab.stat-card
            label="Active Categories"
            :value="$stats['active']"
            icon="list"
            color="#19630E"
        />

        <x-elab.stat-card
            label="Inactive Categories"
            :value="$stats['inactive']"
            icon="list"
            color="#64748B"
        />

        <x-elab.stat-card
            label="Requires Details"
            :value="$stats['requires_details']"
            icon="book"
            color="#A16207"
        />

    </div>


    {{-- Category table --}}

    <section class="elab-card">

        <div class="flex flex-wrap items-center justify-between gap-3">

            <h3 class="elab-section-title">
                All Concern Categories
            </h3>

        </div>


        {{-- Filters --}}

        <form method="GET"
              action="{{ route('admin.concerns.index') }}"
              class="my-4 flex flex-wrap items-center gap-2">

            <div class="min-w-[200px] flex-1">

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search categories..."
                    aria-label="Search concern categories"
                    maxlength="100"
                    class="elab-input w-full"
                >

            </div>

            <select name="status"
                    aria-label="Category status"
                    class="elab-select">

                <option value="">
                    All Statuses
                </option>

                <option value="active"
                    @selected($status === 'active')>

                    Active

                </option>

                <option value="inactive"
                    @selected($status === 'inactive')>

                    Inactive

                </option>

            </select>

            <button type="submit"
                    class="elab-btn elab-btn-primary">

                Filter

            </button>

            @if ($search !== '' || $status !== '')

                <a href="{{ route('admin.concerns.index') }}"
                   class="elab-btn elab-btn-secondary">

                    Reset

                </a>

            @endif

        </form>


        {{-- Table --}}

        <div class="elab-table-wrapper">

            <table class="elab-table">

                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Details Required</th>
                        <th>Display Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($concerns as $concern)

                        <tr>

                            {{-- Category information --}}

                            <td>

                                <div class="flex items-center gap-3">

                                    <div class="elab-stat-icon shrink-0">

                                        <x-elab.icon
                                            name="list"
                                            :size="20"
                                        />

                                    </div>

                                    <div>

                                        <div class="font-semibold text-slate-800">

                                            {{ $concern->name }}

                                        </div>

                                        @if ($concern->description)

                                            <div class="mt-1 max-w-xs text-xs text-slate-500">

                                                {{ $concern->description }}

                                            </div>

                                        @endif

                                        <div class="mt-1 text-xs text-slate-400">

                                            {{ $concern->slug }}

                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- Details requirement --}}

                            <td>

                                @if ($concern->requires_details)

                                    <span class="elab-badge elab-badge-warning">

                                        Required

                                    </span>

                                @else

                                    <span class="elab-badge elab-badge-neutral">

                                        Not required

                                    </span>

                                @endif

                            </td>


                            {{-- Display order --}}

                            <td>

                                <span class="font-medium">

                                    {{ $concern->sort_order }}

                                </span>

                            </td>


                            {{-- Status --}}

                            <td>

                                @if ($concern->is_active)

                                    <span class="elab-badge elab-badge-success">

                                        Active

                                    </span>

                                @else

                                    <span class="elab-badge elab-badge-neutral">

                                        Inactive

                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}

                            <td>

                                <div class="flex flex-wrap items-center gap-2">

                                    <a href="{{ route('admin.concerns.edit', $concern) }}"
                                       class="elab-btn elab-btn-secondary">

                                        Edit

                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.concerns.status', $concern) }}"
                                        x-data
                                        data-confirm="{{ $concern->is_active
                                            ? 'Deactivate this concern category?'
                                            : 'Activate this concern category?' }}"
                                        @submit="if (!window.confirm($el.dataset.confirm)) $event.preventDefault()"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="is_active"
                                            value="{{ $concern->is_active ? 0 : 1 }}"
                                        >

                                        <button
                                            type="submit"
                                            class="elab-btn {{ $concern->is_active
                                                ? 'elab-btn-danger'
                                                : 'elab-btn-primary' }}"
                                        >

                                            {{ $concern->is_active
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
                                            name="list"
                                            :size="28"
                                        />

                                    </div>

                                    <p class="font-semibold">

                                        No concern categories found

                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">

                                        Add a category or adjust your filters.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        @if ($concerns->hasPages())

            <div class="mt-4">

                {{ $concerns->links() }}

            </div>

        @elseif ($concerns->total() > 0)

            <p class="mt-4 text-xs text-slate-500">

                Showing {{ $concerns->total() }} concern categories.

            </p>

        @endif

    </section>

</div>

@endsection
