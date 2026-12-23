<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalAccessoryController;
use App\Http\Controllers\RentalItemController;
use App\Http\Controllers\RentalCategoryController;
use App\Http\Controllers\RentalDivisionController;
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
        Route::resource('rentals', RentalController::class);\n        Route::resource('accessories', RentalAccessoryController::class)->except(['show']);\n        Route::patch('/accessories/{accessory}/stock', [RentalAccessoryController::class, 'adjustStock'])->name('accessories.stock');\n        Route::resource('items', RentalItemController::class)->except(['show']);\n        Route::get('/categories', [RentalCategoryController::class, 'index'])->name('categories.index');\n        Route::post('/categories', [RentalCategoryController::class, 'store'])->name('categories.store');\n        Route::put('/categories/{category}', [RentalCategoryController::class, 'update'])->name('categories.update');\n        Route::delete('/categories/{category}', [RentalCategoryController::class, 'destroy'])->name('categories.destroy');\n        Route::get('/divisions', [RentalDivisionController::class, 'index'])->name('divisions.index');\n        Route::post('/divisions', [RentalDivisionController::class, 'store'])->name('divisions.store');\n        Route::put('/divisions/{division}', [RentalDivisionController::class, 'update'])->name('divisions.update');\n        Route::delete('/divisions/{division}', [RentalDivisionController::class, 'destroy'])->name('divisions.destroy');
        Route::patch('/rentals/{rental}/approve', [RentalController::class, 'approve'])->name('rentals.approve');
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->name('rentals.return');
        Route::delete('/customers/{customer}/images', [CustomerController::class, 'deleteImage'])->name('customers.images.destroy');
        Route::redirect('/home', '/dashboard')->name('home');
    });
