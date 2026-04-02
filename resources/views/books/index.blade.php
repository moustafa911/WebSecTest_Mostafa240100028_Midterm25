@extends('layouts.app')
@section('title', 'Manage Books')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Book Management</h1>
            <p class="text-gray-400 mt-1">Add, edit, and manage library books</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-xl shadow">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Book
        </a>
    </div>

    {{-- Books Table --}}
    <div class="bg-gray-900 border border-gray-800 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-800/50 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Title</th>
                        <th class="px-6 py-4 font-semibold">Author</th>
                        <th class="px-6 py-4 font-semibold">ISBN</th>
                        <th class="px-6 py-4 font-semibold text-center">Copies</th>
                        <th class="px-6 py-4 font-semibold text-center">Status</th>
                        <th class="px-6 py-4 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($books as $book)
                        <tr class="hover:bg-gray-800/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-white">{{ $book->title }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $book->author }}</td>
                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $book->isbn }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg {{ $book->copies > 0 ? 'bg-emerald-900/50 text-emerald-400' : 'bg-red-900/50 text-red-400' }} font-bold text-sm">
                                    {{ $book->copies }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($book->copies > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-900/40 text-emerald-400 text-xs font-medium rounded-full">
                                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span>
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-900/40 text-red-400 text-xs font-medium rounded-full">
                                        <span class="w-1.5 h-1.5 bg-red-400 rounded-full"></span>
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('books.edit', $book) }}" class="p-2 text-indigo-400 hover:text-indigo-300 hover:bg-indigo-900/30 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}" x-data @submit.prevent="if(confirm('Delete this book?')) $el.submit()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-400 hover:text-red-300 hover:bg-red-900/30 rounded-lg transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">No books found. Add your first book!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $books->links() }}
    </div>
</div>
@endsection
