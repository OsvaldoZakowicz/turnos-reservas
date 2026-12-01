<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// vista landing
Route::get('/', LandingController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // ruta a dashboard
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    // rutas a servicios
    Route::resource('services', ServiceController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->middleware('role:admin');
});

Route::middleware(['auth', 'verified', 'role:client'])->group(function () {
    // rutas a reserva de servicios
    Route::get('/reservar/{service}', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/reservar/{service}', [BookingController::class, 'store'])->name('bookings.store');
});

require __DIR__ . '/settings.php';
