@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
    <div class="grid max-w-5xl gap-4 lg:grid-cols-2">
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')

        @if ($user->isLocationAdmin() || $user->isStaff())
            <div class="lg:col-span-2">
                @include('profile.partials.delete-user-form')
            </div>
        @endif
    </div>
@endsection
