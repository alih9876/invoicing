<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\InvoiceController;


// Public routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// // Home redirect
// Route::get('/', function () {
//     return auth()->check()
//         ? redirect()->route('invoices.index')
//         : redirect()->route('login');
// });

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});



Route::middleware('auth')->group(function () {

      // 👇 Add this dashboard route to fix your issue
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices_store', [InvoiceController::class, 'store'])->name('invoices.store');

});

