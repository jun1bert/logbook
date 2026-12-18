
@extends('layouts.admin')

@section('title', 'Edit Concern Category')

@section('content')

<div class="mx-auto max-w-4xl space-y-4">

    {{-- Page heading --}}

    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>

            <h2 class="text-xl font-bold tracking-tight">

                Edit Concern Category

            </h2>

            <p class="mt-1 text-sm text-slate-500">

                Update {{ $concern->name }} and its kiosk configuration.

            </p>

        </div>

        <a href="{{ route('admin.concerns.index') }}"
           class="elab-btn elab-btn-secondary">

            Back to Categories

        </a>

    </div>


    {{-- Validation errors --}}

    @if ($errors->any())

        <div class="elab-alert elab-alert-danger"
             role="alert">

            Please review the highlighted fields.

        </div>

    @endif


    {{-- Edit form --}}

    <form
        method="POST"
        action="{{ route('admin.concerns.update', $concern) }}"
        x-data="{ submitting: false }"
        @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }"
        @pageshow.window="submitting = false"
    >

        @csrf
        @method('PUT')

        @include('admin.concerns.form', [
            'submitLabel' => 'Save Changes'
        ])

    </form>

</div>

@endsection
