<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowController extends Controller
{
    /**
     * Borrow a book — wrapped in DB::transaction().
     * Requirement 11-13: Check stock, handle unavailable, decrement atomically.
     */
    public function borrow(Request $request, Book $book)
    {
        $user = $request->user();

        // Check if member already has 3 active borrows (limit)
        $activeCount = $user->activeBorrows()->count();
        if ($activeCount >= 3) {
            return redirect()->back()
                ->with('error', 'You have reached your borrowing limit (3 books). Please return a book before borrowing another.');
        }

        // Check if member already borrowed this exact book and hasn't returned it
        $alreadyBorrowed = $user->borrows()
            ->where('book_id', $book->id)
            ->where('status', 'active')
            ->exists();

        if ($alreadyBorrowed) {
            return redirect()->back()
                ->with('error', 'You have already borrowed this book. Please return it first.');
        }

        try {
            DB::transaction(function () use ($user, $book) {
                // Re-fetch with a lock to prevent race conditions
                $book = Book::lockForUpdate()->findOrFail($book->id);

                // Requirement 11-12: Check copies > 0
                if ($book->copies <= 0) {
                    throw new \Exception('Book Currently Unavailable');
                }

                // Requirement 13: Decrement copies atomically
                $book->decrement('copies', 1);

                // Create borrow record
                Borrow::create([
                    'user_id'     => $user->id,
                    'book_id'     => $book->id,
                    'borrowed_at' => Carbon::now(),
                    'due_date'    => Carbon::now()->addDays(14),
                    'status'      => 'active',
                ]);
            });

            return redirect()->route('catalogue')
                ->with('success', "You have successfully borrowed \"{$book->title}\". Due in 14 days.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Return a borrowed book — wrapped in DB::transaction().
     */
    public function returnBook(Request $request, Borrow $borrow)
    {
        $user = $request->user();

        // IDOR check: ensure this borrow belongs to the authenticated user
        if ($borrow->user_id !== $user->id) {
            abort(403, 'Access denied.');
        }

        if ($borrow->status === 'returned') {
            return redirect()->back()
                ->with('error', 'This book has already been returned.');
        }

        try {
            DB::transaction(function () use ($borrow) {
                // Lock book row
                $book = Book::lockForUpdate()->findOrFail($borrow->book_id);

                // Increment copies back
                $book->increment('copies', 1);

                // Update borrow record
                $borrow->update([
                    'returned_at' => Carbon::now(),
                    'status'      => 'returned',
                ]);
            });

            return redirect()->route('borrows.history')
                ->with('success', 'Book returned successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to return book. Please try again.');
        }
    }

    /**
     * Requirement 14: Member borrowing history.
     */
    public function history(Request $request)
    {
        $borrows = $request->user()
            ->borrows()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('borrows.history', compact('borrows'));
    }
}
