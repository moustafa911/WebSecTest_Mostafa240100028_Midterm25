<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Public catalogue — anyone can view (guests + all roles).
     */
    public function catalogue()
    {
        $books = Book::orderBy('title')->paginate(12);
        return view('catalogue.index', compact('books'));
    }

    /**
     * Admin/Librarian book management listing.
     */
    public function index()
    {
        $books = Book::orderBy('created_at', 'desc')->paginate(15);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => ['required', 'string', 'max:20', 'unique:books,isbn', 'regex:/^(97[89]-?\d{1,5}-?\d{1,7}-?\d{1,7}-?\d|\d{9}[\dXx])$/'],
            'copies' => 'required|integer|min:0',
        ], [
            'isbn.regex' => 'Please enter a valid ISBN-10 or ISBN-13 (e.g. 978-0132350884).',
        ]);

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn'   => ['required', 'string', 'max:20', 'unique:books,isbn,' . $book->id, 'regex:/^(97[89]-?\d{1,5}-?\d{1,7}-?\d{1,7}-?\d|\d{9}[\dXx])$/'],
            'copies' => 'required|integer|min:0',
        ], [
            'isbn.regex' => 'Please enter a valid ISBN-10 or ISBN-13 (e.g. 978-0132350884).',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book)
    {
        $book->delete(); // Soft delete

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully.');
    }
}
