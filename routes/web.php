<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Public Tracking Routes
Route::get('/track', [\App\Http\Controllers\TrackingController::class, 'index'])->name('tracking.index');
Route::get('/track/result', [\App\Http\Controllers\TrackingController::class, 'show'])->name('tracking.show');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/toggle-rtl', function() {
    session(['rtl' => !session('rtl')]);
    return back();
})->name('toggle.rtl');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::get('branches/active', [\App\Http\Controllers\BranchController::class, 'return_branch'])->name('branches.active');
    Route::resource('branches', \App\Http\Controllers\BranchController::class);
    Route::resource('zones', \App\Http\Controllers\ZoneController::class);
    Route::resource('customers', \App\Http\Controllers\CustomerController::class);
    Route::resource('shipments', \App\Http\Controllers\ShipmentController::class);
    Route::post('shipments/{shipment}/assign', [\App\Http\Controllers\ShipmentController::class, 'assignCourier'])->name('shipments.assign');
    Route::get('/settlements', [\App\Http\Controllers\SettlementController::class, 'index'])->name('settlements.index');
    Route::get('/invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{customer}/{month}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{customer}/{month}/export-pdf', [\App\Http\Controllers\InvoiceController::class, 'exportPDF'])->name('invoices.export_pdf');
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [\App\Http\Controllers\ReportController::class, 'exportPDF'])->name('reports.export_pdf');
    Route::get('/reports/export-excel', [\App\Http\Controllers\ReportController::class, 'exportExcel'])->name('reports.export_excel');
    Route::get('/audit-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('logs.index');
    Route::resource('complaints', \App\Http\Controllers\ComplaintController::class);

    // Courier Routes
    Route::middleware(['role:courier'])->prefix('courier')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\CourierController::class, 'dashboard'])->name('courier.dashboard');
        Route::get('/scan', [\App\Http\Controllers\CourierController::class, 'scanner'])->name('courier.scan');
        Route::post('/shipments/{shipment}/status', [\App\Http\Controllers\CourierController::class, 'updateStatus'])->name('courier.update_status');
        Route::post('/shipments/{shipment}/attempt', [\App\Http\Controllers\DeliveryAttemptController::class, 'store'])->name('courier.attempt');
    });
});

require __DIR__.'/auth.php';
