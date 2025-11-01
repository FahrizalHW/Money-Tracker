<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('transactions.index');
});

Route::resource('transactions', TransactionController::class);
Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('transactions.dashboard');

