
@extends('layouts.admin')

@section('title', 'Add Concern Category')

@section('content')

<div class="mx-auto max-w-4xl space-y-4">

    {{-- Page heading --}}

    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>

            <h2 class="text-xl font-bold tracking-tight">

                Add Concern Category

            </h2>

            <p class="mt-1 text-sm text-slate-500">

                Create a new UConnect assistance concern.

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


    {{-- Create form --}}

    <form
        method="POST"
        action="{{ route('admin.concerns.store') }}"
        x-data="{ submitting: false }"
        @submit="if (submitting) { $event.preventDefault(); } else { submitting = true; }"
        @pageshow.window="submitting = false"
    >

        @csrf

        @include('admin.concerns.form', [
            'submitLabel' => 'Create Category'
        ])

    </form>

</div>

@endsection
