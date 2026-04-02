@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-white">Admin Dashboard</h1>
        <p class="text-gray-400 mt-1">Library management overview</p>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-indigo-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Users</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-emerald-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Books</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['total_books'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-blue-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Active Borrows</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['active_borrows'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 card-hover">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-red-900/50 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Out of Stock</p>
                    <p class="text-2xl font-bold text-white">{{ $stats['out_of_stock'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('books.create') }}" class="flex items-center gap-3 bg-gray-900 border border-gray-800 rounded-2xl p-5 hover:bg-gray-800/50 transition-colors group">
            <div class="w-10 h-10 bg-indigo-900/50 rounded-xl flex items-center justify-center group-hover:bg-indigo-800/50 transition-colors">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </div>
            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Add New Book</span>
        </a>
        <a href="{{ route('admin.librarians.create') }}" class="flex items-center gap-3 bg-gray-900 border border-gray-800 rounded-2xl p-5 hover:bg-gray-800/50 transition-colors group">
            <div class="w-10 h-10 bg-emerald-900/50 rounded-xl flex items-center justify-center group-hover:bg-emerald-800/50 transition-colors">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Create Librarian</span>
        </a>
        <a href="{{ route('admin.roles') }}" class="flex items-center gap-3 bg-gray-900 border border-gray-800 rounded-2xl p-5 hover:bg-gray-800/50 transition-colors group">
            <div class="w-10 h-10 bg-purple-900/50 rounded-xl flex items-center justify-center group-hover:bg-purple-800/50 transition-colors">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <span class="text-sm font-medium text-gray-300 group-hover:text-white transition-colors">Roles & Permissions</span>
        </a>
    </div>

    {{-- Recent Borrows --}}
    <div>
        <h2 class="text-xl font-bold text-white mb-4">Recent Borrowing Activity</h2>
        <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-800/50 text-gray-400 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Member</th>
                            <th class="px-6 py-3 font-semibold">Book</th>
                            <th class="px-6 py-3 font-semibold">Date</th>
                            <th class="px-6 py-3 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse($recentBorrows as $borrow)
                            <tr class="hover:bg-gray-800/30 transition-colors">
                                <td class="px-6 py-3 text-white font-medium">{{ $borrow->user?->name ?? '—' }}</td>
                                <td class="px-6 py-3 text-gray-300">{{ $borrow->book?->title ?? 'Deleted' }}</td>
                                <td class="px-6 py-3 text-gray-400">{{ $borrow->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-3 text-center">
                                    @if($borrow->status === 'active')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-900/40 text-blue-400 text-xs font-medium rounded-full">Active</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-900/40 text-emerald-400 text-xs font-medium rounded-full">Returned</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">No borrowing activity yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
