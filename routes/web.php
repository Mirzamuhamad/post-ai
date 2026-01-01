<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', \App\Http\Livewire\Login::class)->name('login');

Route::middleware(['auth'])->group(function () {
    Route::get('/', \App\Http\Livewire\PosPage::class)->name('pos');
    Route::get('/transaction-summary', \App\Http\Livewire\TransactionSummary::class)->name('transaction.summary');
    Route::get('/kitchen', \App\Http\Livewire\KitchenDisplay::class)->name('kitchen');

    // Admin Only Routes
    Route::middleware(['admin_only'])->group(function () {
        Route::get('/dashboard', \App\Http\Livewire\Dashboard::class)->name('dashboard');
        Route::get('/products', \App\Http\Livewire\ProductList::class)->name('products');
        Route::get('/categories', \App\Http\Livewire\CategoryList::class)->name('categories');
        Route::get('/users', \App\Http\Livewire\UserManagement::class)->name('users');
        Route::get('/transaction-history', \App\Http\Livewire\TransactionHistory::class)->name('transactions.history');
    });
    
    Route::get('/logout', function() {
        auth()->logout();
        return redirect('/login');
    });
});
