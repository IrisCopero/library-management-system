<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('dashboard.index');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');
    
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    
    // Resource Routes
    Route::resource('books', BookController::class);
    Route::resource('members', MemberController::class);
    Route::resource('borrows', BorrowController::class);
    Route::resource('fines', FineController::class);
    Route::resource('catalogs', CatalogController::class);
    
    // Search
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
    
    // Borrow specific routes
    Route::post('/borrows/{borrow}/return', [BorrowController::class, 'returnBook'])->name('borrows.return');
    Route::post('/fines/{fine}/pay', [FineController::class, 'payFine'])->name('fines.pay');

    // Borrow routes
    Route::resource('borrows', BorrowController::class);
    Route::post('borrows/{borrow}/return', [BorrowController::class, 'returnBook'])->name('borrows.return');

    // Fine routes
    Route::resource('fines', FineController::class);
    Route::post('fines/{fine}/pay', [FineController::class, 'pay'])->name('fines.pay');

    //Log out
    Route::get('/test-logout', function() {
    Auth::logout();
    return redirect('/')->with('success', 'Logged out successfully!');
    });
});