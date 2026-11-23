<?php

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

require __DIR__.'/settings.php';
