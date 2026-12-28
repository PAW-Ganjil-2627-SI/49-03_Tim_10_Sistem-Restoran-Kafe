<?php

use App\Http\Controllers\RestaurantApiController;
use Illuminate\Support\Facades\Route;

Route::get('/menu', [RestaurantApiController::class, 'menu'])->name('api.menu');

// Gunakan sesi login yang sama dengan aplikasi web.
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/user', [RestaurantApiController::class, 'user'])->name('api.user');

    Route::middleware('can:internal')->group(function () {
        Route::get('/meja', [RestaurantApiController::class, 'meja'])->name('api.meja');
        Route::get('/staff', [RestaurantApiController::class, 'staff'])->name('api.staff');
        Route::get('/suppliers', [RestaurantApiController::class, 'suppliers'])->name('api.suppliers');
    });
});
