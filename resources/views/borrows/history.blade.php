@extends('layouts.app')
@section('title', 'My Borrowing History')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">My Borrowing History</h1>
            <p class="text-gray-400 mt-1">All books you have borrowed</p>
        </div>
        <a href="{{ route('catalogue') }}" class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Browse Catalogue
        </a>
    </div>

    {{-- Borrows Table --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800/50 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Book Title</th>
                        <th class="px-6 py-4 font-semibold">Author</th>
                        <th class="px-6 py-4 font-semibold">Borrow Date</th>
                        <th class="px-6 py-4 font-semibold">Due Date</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($borrows as $borrow)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-white">{{ $borrow->book?->title ?? 'Deleted Book' }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $borrow->book?->author ?? '—' }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $borrow->borrowed_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-gray-400">{{ $borrow->due_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($borrow->status === 'active')
                                    @if($borrow->isOverdue())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-orange-900/40 text-orange-400 text-xs font-medium rounded-full">
                                            <span class="w-1.5 h-1.5 bg-orange-400 rounded-full animate-pulse"></span>
                                            Overdue
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-900/40 text-blue-400 text-xs font-medium rounded-full">
                                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                                            Active
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-900/40 text-emerald-400 text-xs font-medium rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                                        Returned
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($borrow->status === 'active')
                                    <form method="POST" action="{{ route('borrow.return', $borrow) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-4 py-1.5 bg-emerald-900/40 hover:bg-emerald-800/50 text-emerald-400 text-xs font-medium rounded-lg transition-colors">
                                            Return Book
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-600 text-xs">{{ $borrow->returned_at?->format('M d, Y') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                You haven't borrowed any books yet.
                                <a href="{{ route('catalogue') }}" class="text-indigo-400 hover:text-indigo-300">Browse the catalogue</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-center">
        {{ $borrows->links() }}
    </div>
</div>
@endsection
