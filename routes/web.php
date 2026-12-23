<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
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
        Route::resource('customers', CustomerController::class);
        Route::resource('rentals', RentalController::class);
        Route::patch('/rentals/{rental}/approve', [RentalController::class, 'approve'])->name('rentals.approve');
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->name('rentals.return');
        Route::delete('/customers/{customer}/images', [CustomerController::class, 'deleteImage'])->name('customers.images.destroy');
        Route::redirect('/home', '/dashboard')->name('home');
    });
