<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\HomeController;

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices_store', [InvoiceController::class, 'store'])->name('invoices.store');
    
    Route::get('/', [InvoiceController::class, 'index'])->name('home');
    // Route::get('/', function () {
    //     return view('welcome');
    // });

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
