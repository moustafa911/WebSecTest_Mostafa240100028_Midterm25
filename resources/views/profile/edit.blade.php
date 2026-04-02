@extends('layouts.app')
@section('title', 'My Profile')
@section('meta_description', 'Manage your WebSecT1 profile and account settings.')

@section('content')
@php $authUser = auth()->user()->load('role'); @endphp

<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">👤 My Profile</h1>
    <p class="text-gray-400 mt-1">Manage your account information and security settings.</p>
</div>

{{-- Credit Balance Hero --}}
@if($authUser->hasRole('customer'))
<div class="relative overflow-hidden rounded-2xl p-6 mb-8 bg-gradient-to-r from-emerald-900 to-teal-900 border border-emerald-700/40 shadow-xl">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-emerald-300 text-sm font-medium uppercase tracking-widest mb-1">💳 Credit Balance</p>
            <div class="text-5xl font-black text-white">${{ number_format($authUser->credit, 2) }}</div>
            <p class="text-emerald-400 text-sm mt-2">Use this balance to purchase items in the store.</p>
        </div>
        <div class="w-20 h-20 bg-emerald-800/50 rounded-2xl flex items-center justify-center">
            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
        </div>
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Update Profile Info --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 shadow">
        <h2 class="text-lg font-semibold text-white mb-5 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Profile Information
        </h2>

        <form method="POST" action="{{ route('profile.update') }}" id="profile-update-form">
            @csrf @method('PATCH')

            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-1.5">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $authUser->name) }}" required
                           class="w-full bg-gray-800 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $authUser->email) }}" required
                           class="w-full bg-gray-800 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-indigo-900 text-indigo-300 text-xs rounded-full font-semibold">
                        {{ ucfirst($authUser->role?->name ?? 'No Role') }}
                    </span>
                    <span class="text-gray-600 text-xs">Your account role</span>
                </div>
            </div>

            @if (session('status') === 'profile-updated')
                <div class="mt-3 text-emerald-400 text-sm">Profile updated successfully.</div>
            @endif

            <button type="submit" id="save-profile-btn" class="mt-5 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-colors shadow">
                Save Changes
            </button>
        </form>
    </div>

    {{-- Update Password --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 shadow">
        <h2 class="text-lg font-semibold text-white mb-5 flex items-center gap-2">
            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Change Password
        </h2>

        <form method="POST" action="{{ route('password.update') }}" id="password-update-form">
            @csrf @method('PUT')

            <div class="space-y-4">
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-300 mb-1.5">Current Password</label>
                    <input type="password" name="current_password" id="current_password"
                           class="w-full bg-gray-800 border {{ $errors->updatePassword->has('current_password') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="••••••••">
                    @error('current_password', 'updatePassword')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-300 mb-1.5">New Password</label>
                    <input type="password" name="password" id="new_password"
                           class="w-full bg-gray-800 border {{ $errors->updatePassword->has('password') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Min. 8 characters">
                    @error('password', 'updatePassword')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Repeat new password">
                </div>
            </div>

            @if (session('status') === 'password-updated')
                <div class="mt-3 text-emerald-400 text-sm">Password updated successfully.</div>
            @endif

            <button type="submit" id="save-password-btn" class="mt-5 px-6 py-2.5 bg-purple-700 hover:bg-purple-600 text-white text-sm font-semibold rounded-xl transition-colors shadow">
                Update Password
            </button>
        </form>
    </div>
</div>

{{-- Delete Account --}}
<div class="mt-6 bg-gray-900 border border-red-900/40 rounded-2xl p-6 shadow" x-data="{ showConfirm: false }">
    <h2 class="text-lg font-semibold text-red-400 mb-2 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        Delete Account
    </h2>
    <p class="text-gray-400 text-sm mb-4">Permanently delete your account and all associated data. This action cannot be undone.</p>

    <button @click="showConfirm = true" id="delete-account-trigger"
            class="px-5 py-2.5 bg-red-900 hover:bg-red-800 text-red-300 text-sm font-semibold rounded-xl border border-red-700 transition-colors">
        Delete My Account
    </button>

    <div x-show="showConfirm" x-cloak class="mt-4 p-4 bg-red-950 border border-red-700 rounded-xl">
        <p class="text-red-300 text-sm mb-4 font-medium">Enter your password to confirm deletion:</p>
        <form method="POST" action="{{ route('profile.destroy') }}" id="delete-account-form">
            @csrf @method('DELETE')
            <input type="password" name="password" id="delete_password" required
                   class="w-full bg-gray-900 border border-red-700 text-white rounded-xl px-4 py-2.5 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-red-500"
                   placeholder="Your password">
            @error('password', 'userDeletion')<p class="text-red-400 text-xs mb-2">{{ $message }}</p>@enderror
            <div class="flex gap-2">
                <button type="submit" class="px-5 py-2 bg-red-700 hover:bg-red-600 text-white text-sm font-semibold rounded-lg transition-colors">Confirm Delete</button>
                <button type="button" @click="showConfirm = false" class="px-5 py-2 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm font-semibold rounded-lg transition-colors">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endsection
