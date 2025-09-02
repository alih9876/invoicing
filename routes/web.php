<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProvinceController;
use App\Http\Controllers\HsCodeController;
use App\Http\Controllers\SaleTypeController;
use App\Http\Controllers\SROScheduleController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\UomController;
use App\Http\Controllers\SettingsController;

use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\HomeController;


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

 // 👇 Add this secure route
Route::get('/run-queue', function () {
    // Run queue worker for 1 job only (then exit)
    \Illuminate\Support\Facades\Artisan::call('queue:work', [
        '--once' => true,           // Process only 1 job
        '--timeout' => 60,          // Max 60 sec per job
        '--sleep' => 3,             // Wait 3 sec if queue empty
        '--tries' => 3,             // Retry failed jobs 3 times
        '--queue' => 'default',     // Specify queue
    ]);
    $output = \Illuminate\Support\Facades\Artisan::output();
    \Log::info('Queue run via web:', ['output' => $output]);
    return response()->json([
        'message' => 'Queue worker ran once.',
        'output' => $output,
    ]);
})->name('queue.run');



Route::get('/sync-uoms-now', function () {
   
    // Dispatch the job to the queue
    \App\Jobs\UomsJob::dispatch();

    return response()->json(['status' => 'UOM sync job queued']);
});



Route::get('run-migrations',function () {
    $exitCode = 
    Artisan::call('migrate', [
                    '--force' => true
    ]);
    print_r('Migration Command Executed Successfully');
    print_r('<br>');
    return $exitCode;
})->name('run-migrations');



Route::middleware('auth')->group(function () {

      // 👇 Add this dashboard route to fix your issue
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
     Route::get('/invoices/view_detail/{id}', [InvoiceController::class, 'viewDetail'])->name('invoices.view_detail');
    Route::post('/invoices_store', [InvoiceController::class, 'store'])->name('invoices.store');

    Route::get('hs-codes/upload', [DashboardController::class, 'showUploadForm'])->name('hs_codes.upload');
    Route::post('hs-codes/import', [DashboardController::class, 'import'])->name('hs_codes.import');

    Route::get('/provinces', [ProvinceController::class, 'index'])->name('provinces.index');
    Route::post('/provinces/sync', [ProvinceController::class, 'sync'])->name('provinces.sync');


    Route::get('/hs_codes', [HsCodeController::class, 'index'])->name('hs_codes.index');
    Route::post('/hs_codes/sync', [HsCodeController::class, 'sync'])->name('hs_codes.sync');


    Route::get('/sales_type', [SaleTypeController::class, 'index'])->name('sales_type.index');
    Route::post('/sales_type/sync', [SaleTypeController::class, 'sync'])->name('sales_type.sync');


    Route::get('/sro_schedule', [SROScheduleController::class, 'index'])->name('sro_schedule.index');
    Route::post('/sro_schedule/sync', [SROScheduleController::class, 'sync'])->name('sro_schedule.sync');

    Route::get('/rates', [RateController::class, 'index'])->name('rates.index');
    Route::post('/rates/sync', [RateController::class, 'syncRates'])->name('rates.sync');


    Route::get('/uom', [UomController::class, 'index'])->name('uom.index');
  

    Route::get('/get-rates-by-sale-type/{type_id}', [InvoiceController::class, 'getRatesBySaleType']);
    Route::get('/get-uoms-by-hs-code/{id}', [InvoiceController::class, 'getUomsByHsCode']);
    Route::get('/get-registration-type', [InvoiceController::class, 'getRegistrationType']);
    Route::get('/get-status-type', [InvoiceController::class, 'getStatusType']);



    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');



});

