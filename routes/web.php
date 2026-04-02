<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ──────────────────────────────────────────────────────────
Route::get('/', [BookController::class, 'catalogue'])->name('home');
Route::get('/catalogue', [BookController::class, 'catalogue'])->name('catalogue');

// ─── Authenticated Routes ─────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard (redirects by role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze default)
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ─── Member Routes ───────────────────────────────────────────────────────
    Route::middleware('role:member')->group(function () {
        Route::post('/borrow/{book}',    [BorrowController::class, 'borrow'])->name('borrow.store');
        Route::post('/return/{borrow}',  [BorrowController::class, 'returnBook'])->name('borrow.return');
        Route::get('/my-borrows',        [BorrowController::class, 'history'])->name('borrows.history');
        Route::get('/my-profile',        [MemberController::class, 'profile'])->name('member.profile');
    });

    // ─── Admin + Librarian Routes ────────────────────────────────────────────
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/books',              [BookController::class, 'index'])->name('books.index');
        Route::get('/books/create',       [BookController::class, 'create'])->name('books.create');
        Route::post('/books',             [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit',  [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}',       [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}',    [BookController::class, 'destroy'])->name('books.destroy');
        Route::get('/members',            [AdminController::class, 'users'])->name('members.index');
    });

    // ─── Admin-Only Routes ───────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard',          [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/librarians/create',  [AdminController::class, 'createLibrarian'])->name('admin.librarians.create');
        Route::post('/admin/librarians',        [AdminController::class, 'storeLibrarian'])->name('admin.librarians.store');
        Route::get('/admin/roles',              [AdminController::class, 'rolesPermissions'])->name('admin.roles');
        Route::get('/admin/users/{user}/edit',  [AdminController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/admin/users/{user}',       [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/admin/users/{user}',    [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    });
});

require __DIR__.'/auth.php';
