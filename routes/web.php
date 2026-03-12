<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ReservationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Harus Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Vehicles CRUD
    Route::resource('vehicles', VehicleController::class);

    // Drivers CRUD
    Route::resource('drivers', DriverController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Reservation Export (HARUS di atas resource)
    |--------------------------------------------------------------------------
    */
    Route::get('/reservations/export', [ReservationController::class, 'export'])
        ->name('reservations.export');

    /*
    |--------------------------------------------------------------------------
    | Reservations CRUD
    |--------------------------------------------------------------------------
    */
    Route::resource('reservations', ReservationController::class);

    // Approve / Reject
    Route::post('/reservations/{reservation}/approve', [ReservationController::class, 'approve'])
        ->name('reservations.approve');

    Route::post('/reservations/{reservation}/reject', [ReservationController::class, 'reject'])
        ->name('reservations.reject');

});

require __DIR__.'/auth.php';