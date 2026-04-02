@extends('layouts.app')
@section('title', 'My Library Profile')

@section('content')
<div class="space-y-8">
    {{-- Profile Header --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6">
            <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center text-3xl font-bold text-white shadow-lg">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-white">{{ $user->name }}</h1>
                <p class="text-gray-400">{{ $user->email }}</p>
                <div class="flex items-center gap-3 mt-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-900/50 text-indigo-300 text-sm font-medium rounded-full">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ ucfirst($user->role?->name ?? 'Member') }}
                    </span>
                    <span class="text-gray-500 text-sm">Member since {{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Borrowing Status Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-blue-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Currently Borrowed</p>
                    <p class="text-2xl font-bold text-white">{{ $activeCount }}</p>
                </div>
            </div>
            <div class="bg-gray-800 rounded-full h-2 overflow-hidden">
                <div class="bg-blue-500 h-full rounded-full transition-all duration-500" style="width: {{ ($activeCount / $borrowLimit) * 100 }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2">{{ $activeCount }} of {{ $borrowLimit }} books used</p>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-emerald-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Remaining Slots</p>
                    <p class="text-2xl font-bold text-white">{{ $borrowLimit - $activeCount }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500">You can borrow {{ $borrowLimit - $activeCount }} more {{ Str::plural('book', $borrowLimit - $activeCount) }}</p>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-purple-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Borrowed</p>
                    <p class="text-2xl font-bold text-white">{{ $totalBorrowed }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500">Lifetime borrowing count</p>
        </div>
    </div>

    {{-- Active Borrows --}}
    @if($activeBorrows->count() > 0)
        <div>
            <h2 class="text-xl font-bold text-white mb-4">Currently Borrowed Books</h2>
            <div class="space-y-3">
                @foreach($activeBorrows as $borrow)
                    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-indigo-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-white">{{ $borrow->book?->title }}</h3>
                                <p class="text-sm text-gray-400">by {{ $borrow->book?->author }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <p class="text-sm text-gray-400">Due Date</p>
                                <p class="font-semibold {{ $borrow->isOverdue() ? 'text-orange-400' : 'text-white' }}">
                                    {{ $borrow->due_date->format('M d, Y') }}
                                    @if($borrow->isOverdue())
                                        <span class="text-xs text-orange-400">(Overdue)</span>
                                    @endif
                                </p>
                            </div>
                            <form method="POST" action="{{ route('borrow.return', $borrow) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-emerald-900/40 hover:bg-emerald-800/50 text-emerald-400 text-sm font-medium rounded-xl transition-colors">
                                    Return
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center">
            <svg class="w-16 h-16 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <p class="text-gray-500 text-lg mb-2">No books currently borrowed</p>
            <a href="{{ route('catalogue') }}" class="text-indigo-400 hover:text-indigo-300 text-sm font-medium">Browse the catalogue →</a>
        </div>
    @endif
</div>
@endsection
