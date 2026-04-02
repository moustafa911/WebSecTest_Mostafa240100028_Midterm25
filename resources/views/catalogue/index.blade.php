@extends('layouts.app')
@section('title', 'Library Catalogue')
@section('meta_description', 'Browse our library catalogue — borrow books online.')

@section('content')
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Library Catalogue</h1>
            <p class="text-gray-400 mt-1">Browse and borrow from our collection</p>
        </div>
        <div class="flex items-center gap-2 text-sm text-gray-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            <span>{{ $books->total() }} books in catalogue</span>
        </div>
    </div>

    {{-- Book Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($books as $book)
            <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden card-hover">
                {{-- Book cover placeholder --}}
                <div class="h-40 bg-gradient-to-br from-indigo-900/60 to-purple-900/60 flex items-center justify-center">
                    <svg class="w-16 h-16 text-indigo-400/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>

                <div class="p-5 space-y-3">
                    <div>
                        <h3 class="text-lg font-bold text-white leading-tight">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-400 mt-1">by {{ $book->author }}</p>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span class="bg-gray-800 px-2 py-1 rounded-md">ISBN: {{ $book->isbn }}</span>
                    </div>

                    {{-- Availability --}}
                    <div class="flex items-center justify-between">
                        @if($book->copies > 0)
                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-400">
                                <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                                {{ $book->copies }} {{ Str::plural('copy', $book->copies) }} available
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-sm font-medium text-red-400">
                                <span class="w-2 h-2 bg-red-400 rounded-full"></span>
                                Unavailable
                            </span>
                        @endif
                    </div>

                    {{-- Borrow Button --}}
                    @auth
                        @if(auth()->user()->hasRole('member'))
                            @if($book->copies > 0)
                                <form method="POST" action="{{ route('borrow.store', $book) }}">
                                    @csrf
                                    <button type="submit" class="w-full btn-primary py-2.5 text-white text-sm font-semibold rounded-xl shadow">
                                        Borrow This Book
                                    </button>
                                </form>
                            @else
                                <button disabled class="w-full py-2.5 bg-gray-800 text-gray-500 text-sm font-semibold rounded-xl cursor-not-allowed">
                                    Book Currently Unavailable
                                </button>
                            @endif
                        @endif
                    @else
                        {{-- Requirement 9: Guest sees login redirect --}}
                        <a href="{{ route('login') }}" class="block w-full text-center btn-primary py-2.5 text-white text-sm font-semibold rounded-xl shadow">
                            Login to Borrow
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-16 h-16 text-gray-700 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="text-gray-500 text-lg">No books in the catalogue yet.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $books->links() }}
    </div>
</div>
@endsection
