<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    Route::get('/data-guru', function () {
    return view('portofolio.data-guru');
    })->name('data.guru');

    // Halaman About
    Route::get('/about', function () {
    return view('portofolio.about');
    })->name('about');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});