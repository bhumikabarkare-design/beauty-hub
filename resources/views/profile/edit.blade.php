@extends('layouts.app')

@section('content')
<div class="container mt-5">

    <div class="card shadow p-4 mb-4">
        <h4 class="text-danger">Profile Information</h4>
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="card shadow p-4 mb-4">
        <h4 class="text-danger">Update Password</h4>
        @include('profile.partials.update-password-form')
    </div>

    <div class="card shadow p-4">
        <h4 class="text-danger">Delete Account</h4>
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection