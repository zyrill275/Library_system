<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookLoanController;
use App\Http\Controllers\BookReviewController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)
        ->except(['destroy']);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/books/{book}/borrow', [BookController::class, 'borrow'])->name('books.borrow');
    Route::post('/books/{book}/return', [BookController::class, 'giveBack'])->name('books.return');
    Route::get('/borrowing-history', [BookLoanController::class, 'index'])->name('loans.index');
    Route::post('/books/{book}/reviews', [BookReviewController::class, 'store'])->name('books.reviews.store');
    // any other route that changes data goes in here too
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');
});
