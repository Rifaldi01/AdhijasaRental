<?php

use App\Http\Controllers\CustomerController;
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

        Route::middleware('role:superAdmin|admin|manager')->group(function () {
            Route::resource('customers', CustomerController::class);
            Route::delete('/customers/{customer}/images', [CustomerController::class, 'deleteImage'])->name('customers.images.destroy');
        });
    });
