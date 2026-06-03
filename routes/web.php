<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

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

// Route untuk dashboard (protected)
// Route::middleware('auth')->get('/dashboard', function () {
//     return view('pages.dashboard.dashboard');
// })->name('dashboard.index');


