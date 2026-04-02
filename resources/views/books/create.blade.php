@extends('layouts.app')
@section('title', 'Add New Book')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('books.index') }}" class="inline-flex items-center gap-1 text-sm text-indigo-400 hover:text-indigo-300 transition-colors mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Books
        </a>
        <h1 class="text-3xl font-bold text-white">Add New Book</h1>
        <p class="text-gray-400 mt-1">Add a new book to the library catalogue</p>
    </div>

    <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8">
        <form method="POST" action="{{ route('books.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="title" class="block text-sm font-medium text-gray-300 mb-1.5">Title <span class="text-red-400">*</span></label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required
                       class="w-full bg-gray-800 border {{ $errors->has('title') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="e.g. Clean Code">
                @error('title')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="author" class="block text-sm font-medium text-gray-300 mb-1.5">Author <span class="text-red-400">*</span></label>
                <input id="author" type="text" name="author" value="{{ old('author') }}" required
                       class="w-full bg-gray-800 border {{ $errors->has('author') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="e.g. Robert C. Martin">
                @error('author')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="isbn" class="block text-sm font-medium text-gray-300 mb-1.5">ISBN <span class="text-red-400">*</span></label>
                <input id="isbn" type="text" name="isbn" value="{{ old('isbn') }}" required
                       class="w-full bg-gray-800 border {{ $errors->has('isbn') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="e.g. 978-0132350884">
                @error('isbn')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="copies" class="block text-sm font-medium text-gray-300 mb-1.5">Copies Available <span class="text-red-400">*</span></label>
                <input id="copies" type="number" name="copies" value="{{ old('copies', 1) }}" required min="0"
                       class="w-full bg-gray-800 border {{ $errors->has('copies') ? 'border-red-500' : 'border-gray-700' }} text-white rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors placeholder-gray-600"
                       placeholder="0">
                @error('copies')
                    <p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-primary px-8 py-3 text-white font-bold rounded-xl shadow-lg">
                    Add Book
                </button>
                <a href="{{ route('books.index') }}" class="px-6 py-3 bg-gray-800 hover:bg-gray-700 text-gray-300 font-medium rounded-xl transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
