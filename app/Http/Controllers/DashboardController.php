<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user()->load('role');

        if (! $user->role) {
            return view('dashboard');
        }

        return match (strtolower($user->role->name)) {
            'admin'     => redirect()->route('admin.dashboard'),
            'librarian' => redirect()->route('books.index'),
            default     => redirect()->route('member.profile'),
        };
    }
}
