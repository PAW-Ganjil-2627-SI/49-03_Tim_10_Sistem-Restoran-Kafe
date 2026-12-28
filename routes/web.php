<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Halaman Portal Utama Penghubung 4 Modul (http://127.0.0.1:8000)
Route::get('/', function () {
    $accountAction = auth()->check()
        ? '<form method="POST" action="'.e(route('logout')).'">'
            .csrf_field()
            .'<button type="submit">Logout</button></form>'
        : '<a href="'.e(route('login')).'">Halaman Login</a>';

    return '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Sistem Restoran & Cafe - Kelompok 10</title>
        <style>
            body { font-family: sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
            .card { background: white; padding: 32px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); max-width: 520px; width: 100%; text-align: center; }
            h1 { margin-top: 0; color: #1e293b; font-size: 22px; }
            p { color: #64748b; margin-bottom: 24px; }
            .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
            a { display: block; padding: 14px; background: #2563eb; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; }
            a:hover { background: #1d4ed8; }
            .auth { margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0; }
            .auth form { margin: 0; }
            .auth button { font: inherit; font-weight: bold; color: white; border: 0; border-radius: 8px; cursor: pointer; }
            .auth a, .auth button { background: #475569; display: inline-block; padding: 10px 20px; font-size: 14px; }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>Sistem Informasi Restoran & Cafe</h1>
            <p>Pilih modul operasional untuk membuka halaman:</p>
            <div class="grid">
                <a href="/menu">1. Buku Menu</a>
                <a href="/meja">2. Master Meja & Area</a>
                <a href="/staff">3. Staff & Pegawai</a>
                <a href="/suppliers">4. Supplier Bahan Baku</a>
            </div>
            <div class="auth">
                ' . $accountAction . '
            </div>
        </div>
    </body>
    </html>';
})->name('home');

// Daftar menu tetap dapat dibaca oleh tamu.
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

Route::middleware(['auth', 'can:internal'])->group(function () {
    Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');
    Route::resource('meja', MejaController::class)
        ->only(['create', 'store', 'edit', 'update'])->middleware('can:manage-meja');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/detail', [StaffController::class, 'detail'])->middleware('can:operational-access')->name('staff.detail');

    Route::middleware('can:admin')->group(function () {
        Route::resource('menu', MenuController::class)->except(['index', 'show']);
        Route::delete('/meja/{meja}', [MejaController::class, 'destroy'])->name('meja.destroy');
        Route::resource('staff', StaffController::class)
            ->parameters(['staff' => 'staff'])->only(['store', 'edit', 'update', 'destroy']);
    });

    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::resource('suppliers', SupplierController::class)
        ->except(['index'])->middleware('can:operational-access');
});

// Rute Auth & Register
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('login.store');
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});