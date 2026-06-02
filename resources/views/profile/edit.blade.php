@extends('layouts.app')

@section('page-title', 'My Profile')
@section('page-subtitle', 'Update your personal information and security settings')

@section('content')
    <div class="space-y-6">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Personal Information</h2>
            <div class="mt-6 max-w-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Change Password</h2>
            <div class="mt-6 max-w-2xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Delete Account</h2>
            <div class="mt-6 max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
