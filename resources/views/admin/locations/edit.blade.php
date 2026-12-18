
@extends('layouts.admin')

@section('title', 'Edit Location')

@section('content')

<div class="mx-auto max-w-4xl space-y-4">

    {{-- Page heading --}}

    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>

            <h2 class="text-xl font-bold tracking-tight">
                Edit Location
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Update the configuration for {{ $location->name }}.
            </p>

        </div>

        <a
            href="{{ route('admin.locations.index') }}"
            class="elab-btn elab-btn-secondary"
        >
            &larr; Back to Locations
        </a>

    </div>


    {{-- Validation summary --}}

    @if ($errors->any())

        <div class="elab-alert elab-alert-danger" role="alert">

            <div>

                <p class="font-semibold">
                    Please correct the following:
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif


    {{-- Edit form --}}

    <form
        method="POST"
        action="{{ route('admin.locations.update', $location) }}"
        class="space-y-4"

        x-data="{ submitting: false }"

        @submit="
            if (submitting) {
                $event.preventDefault();
            } else {
                submitting = true;
            }
        "

        @pageshow.window="submitting = false"
    >

        @csrf
        @method('PUT')

        @include('admin.locations.form')

    </form>

</div>

@endsection
