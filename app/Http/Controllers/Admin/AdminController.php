<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Admin dashboard with library statistics.
     */
    public function dashboard()
    {
        $stats = [
            'total_users'      => User::count(),
            'total_books'      => Book::count(),
            'total_borrows'    => Borrow::count(),
            'active_borrows'   => Borrow::where('status', 'active')->count(),
            'returned_borrows' => Borrow::where('status', 'returned')->count(),
            'low_stock'        => Book::where('copies', '<', 3)->where('copies', '>', 0)->count(),
            'out_of_stock'     => Book::where('copies', 0)->count(),
        ];

        $recentBorrows = Borrow::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBorrows'));
    }

    /**
     * Requirement 5: Admin and Librarians can view all registered members.
     */
    public function users()
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Requirement 3: Admin can create Librarian accounts.
     */
    public function createLibrarian()
    {
        return view('admin.librarians.create');
    }

    public function storeLibrarian(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $librarianRole = Role::where('name', 'librarian')->first();

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id'  => $librarianRole?->id,
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Librarian account created successfully.');
    }

    /**
     * Requirement 4: Admin can view roles and their permissions.
     */
    public function rolesPermissions()
    {
        $roles = Role::with('permissions')->get();
        return view('admin.roles', compact('roles'));
    }

    /**
     * Edit a user (admin only).
     */
    public function editUser(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update a user's details (admin only).
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'role_id' => $request->role_id,
        ]);

        return redirect()->route('members.index')
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Delete a user (admin only, cannot delete self or other admins).
     */
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('members.index')
                ->with('error', 'You cannot delete your own account.');
        }

        if ($user->hasRole('admin')) {
            return redirect()->route('members.index')
                ->with('error', 'Cannot delete an admin account.');
        }

        $user->delete();

        return redirect()->route('members.index')
            ->with('success', "User '{$user->name}' deleted successfully.");
    }
}
