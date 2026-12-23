<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Auth::routes([
    'verify' => true,
    'register' => false,
]);

Route::middleware(['auth', 'verified', 'role:superAdmin|admin|manager|gudang'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::redirect('/home', '/dashboard')->name('home');
    });
