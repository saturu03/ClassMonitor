<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\OfficerController;
use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/scan', [ScanController::class, 'index'])
        ->middleware('role:admin,petugas')
        ->name('scan.index');
    Route::post('/check-in', CheckInController::class)
        ->middleware('role:admin,petugas')
        ->name('checkin');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('guests', GuestController::class)->except(['show']);
        Route::post('guests/{guest}/send-email', [GuestController::class, 'sendEmail'])->name('guests.send-email');
        Route::post('guests/send-bulk-email', [GuestController::class, 'sendBulkEmail'])->name('guests.send-bulk-email');

        Route::resource('officers', OfficerController::class)->only(['index', 'create', 'store', 'destroy']);
    });
});

require __DIR__.'/settings.php';
