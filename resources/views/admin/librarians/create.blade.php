@extends('layouts.app')
@section('title', 'Create Librarian Account')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 text-sm text-indigo-400 hover:text-indigo-300 transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Dashboard
        </a>
        <h1 class="text-3xl font-bold text-white">Create Librarian Account</h1>
        <p class="text-gray-400 mt-1">Librarian accounts can only be created by administrators</p>
    </div>

    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.librarians.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1.5">Full Name <span class="text-red-400">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="w-full bg-gray-800 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="Librarian Name">
                @error('name')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address <span class="text-red-400">*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-gray-800 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="librarian@library.com">
                @error('email')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password <span class="text-red-400">*</span></label>
                <input id="password" type="password" name="password" required
                       class="w-full bg-gray-800 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                       placeholder="Min. 8 characters">
                @error('password')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Confirm Password <span class="text-red-400">*</span></label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full bg-gray-800 border border-gray-700 text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors"
                       placeholder="Repeat password">
            </div>

            <div class="bg-amber-900/30 border border-amber-700/50 rounded-xl p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-sm text-amber-300">This account will be assigned the <strong>Librarian</strong> role with permissions to manage books and view members.</p>
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg">
                    Create Librarian Account
                </button>
                <a href="{{ route('admin.dashboard') }}" class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-medium rounded-xl transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
