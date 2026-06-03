<?php

use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;

// Route untuk halaman login (GET)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard.index');
    }
    return view('auth.login');
})->name('login');

Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.index');


Route::post('/login', [AuthController::class, 'login'])->name('login.post');
// Route untuk logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/apoteker', [ApotekerController::class, 'index'])
        ->name('apoteker.index');
    Route::post('/apoteker', [ApotekerController::class, 'store'])
        ->name('apoteker.store');
    Route::put('/apoteker/{id}', [ApotekerController::class, 'update'])
        ->name('apoteker.update');
    Route::delete('/apoteker/{id}', [ApotekerController::class, 'destroy'])
        ->name('apoteker.destroy');

    Route::get('/pelanggan', [PelangganController::class, 'index'])
        ->name('pelanggan.index');
    Route::post('/pelanggan', [PelangganController::class, 'store'])
        ->name('pelanggan.store');
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])
        ->name('pelanggan.update');
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');

    Route::get('/supplier', [SupplierController::class, 'index'])
        ->name('supplier.index');
    Route::post('/supplier', [SupplierController::class, 'store'])
        ->name('supplier.store');
    Route::put('/supplier/{id}', [SupplierController::class, 'update'])
        ->name('supplier.update');
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])
        ->name('supplier.destroy');

    Route::get('/obat', [ObatController::class, 'index'])
        ->name('obat.index');
    Route::post('/obat', [ObatController::class, 'store'])
        ->name('obat.store');
    Route::put('/obat/{id}', [ObatController::class, 'update'])
        ->name('obat.update');
    Route::delete('/obat/{id}', [ObatController::class, 'destroy'])
        ->name('obat.destroy');
});


