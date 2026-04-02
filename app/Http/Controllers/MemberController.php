<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Requirement 10: Member profile page showing borrow status.
     */
    public function profile(Request $request)
    {
        $user = $request->user()->load('role');

        $activeBorrows = $user->borrows()
            ->with('book')
            ->where('status', 'active')
            ->orderBy('due_date', 'asc')
            ->get();

        $totalBorrowed = $user->borrows()->count();
        $activeCount   = $activeBorrows->count();
        $borrowLimit   = 3;

        return view('member.profile', compact(
            'user', 'activeBorrows', 'totalBorrowed', 'activeCount', 'borrowLimit'
        ));
    }
}
