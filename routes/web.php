<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Rute Form Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Rute Pemrosesan Login & Logout
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Rute Halaman Dashboard (Dilindungi Middleware)
Route::middleware('auth')->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard'); 
        });

    Route::get('/guru', function () {
        return view('guru.dashboard');
        });
});