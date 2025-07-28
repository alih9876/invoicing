<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InvoiceController;

Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::post('/invoices_store', [InvoiceController::class, 'store'])->name('invoices.store');

Route::get('/', [InvoiceController::class, 'index'])->name('home');
// Route::get('/', function () {
//     return view('welcome');
// });
