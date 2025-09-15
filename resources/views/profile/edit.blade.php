{{-- Profile Page --}}
@extends(auth()->user()->hasRole('Admin') ? 'layouts.admin' : 'layouts.app')

@section(auth()->user()->hasRole('Admin') ? 'admin-content' : 'content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8 space-y-8">

    {{-- Heading --}}
    <div class="bg-white shadow-md rounded-lg p-6">
        <h1 class="text-2xl font-bold text-gray-800">Profile</h1>
        <p class="mt-2 text-sm text-gray-600">Manage your profile information, password, and account settings.</p>
    </div>

    {{-- Update Profile Information --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Update Profile Information</h2>
        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- Update Password --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Change Password</h2>
        @include('profile.partials.update-password-form')
    </div>

    {{-- Delete Account --}}
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-red-600 mb-4">Delete Account</h2>
        <p class="text-sm text-gray-600 mb-4">
            Once your account is deleted, all of its resources and data will be permanently deleted. 
            Please download any data you wish to retain before continuing.
        </p>
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection
